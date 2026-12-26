<?php
/**
 ***********************************************************************************************
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 ***********************************************************************************************
 */

/**
 * @class PaymentService
 * @brief Marks the membership fee of a member as paid
 *
 * The service performs the same steps as the page payments.php when a payment date is entered,
 * but for the organization passed as parameter instead of the current organization, so that
 * other plugins (for example cashbook) can use it.
 *
 * markPaid() and markUnpaid() only change the values of the user object and do not call save().
 * The caller saves the user, either itself or with saveUser(). Saving writes the change history
 * of Admidio if it is enabled; saveUser() can keep the changes out of the notification
 * about profile changes.
 */
namespace AdmidioPlugin\MembershipFee\Service;

use Admidio\Users\Entity\User;

class PaymentService
{
    /**
     * Returns the payment date of the membership fee in the profile fields of the organization
     * @param User $user  User object, already read
     * @param int  $orgId Id of the organization whose profile fields are used
     * @return string Payment date in the format Y-m-d, or an empty string if no payment date is set
     */
    public static function getPaidDate(User $user, int $orgId): string
    {
        return (string) $user->getValue('PAID' . $orgId, 'Y-m-d');
    }

    /**
     * Marks the membership fee of the user as paid in the profile fields of the organization
     *
     * - sets PAID<orgId> to the given date
     * - sets SEQUENCETYPE<orgId> to RCUR if it is still FRST (empty) and the fee was collected
     *   by direct debit, i.e. DUEDATE<orgId> is set
     * - clears the data of a mandate change (ORIG_MANDATEID<orgId>, ORIG_IBAN, ORIG_DEBTOR_AGENT)
     * - clears DUEDATE<orgId>
     *
     * If a payment date already exists and is replaced ($overwrite), only PAID<orgId> is changed.
     * The first payment date has already completed the direct debit; a mandate change or due date
     * entered since then belongs to the next one and must be kept.
     *
     * @param User   $user      User object, already read; it is changed but not saved
     * @param int    $orgId     Id of the organization whose profile fields are used
     * @param string $paidDate  Payment date in the format of the profile field (as payments.php passes it)
     * @param bool   $overwrite If false (default) nothing is changed when a payment date already exists;
     *                          if true the existing payment date is replaced
     * @return bool true if the user object was changed, false if a payment date already existed
     *              and $overwrite is false
     */
    public static function markPaid(User $user, int $orgId, string $paidDate, bool $overwrite = false): bool
    {
        $hasPaidDate = strlen((string) $user->getValue('PAID' . $orgId)) !== 0;
        if ($hasPaidDate && !$overwrite) {
            return false;
        }

        $user->setValue('PAID' . $orgId, $paidDate);

        // nur das Datum einer bereits eingetragenen Zahlung wird korrigiert: der Einzug ist schon abgeschlossen,
        // Mandatsaenderung und Faelligkeitsdatum gehoeren bereits zum naechsten Einzug und bleiben erhalten
        if ($hasPaidDate) {
            return true;
        }

        // BEZAHLT bedeutet, es hat bereits eine Zahlung stattgefunden,
        // die naechste Zahlung kann nur eine Folgelastschrift sein;
        // der Lastschrifttyp wird aber nur geaendert, wenn der Einzug per SEPA stattfand (Faelligkeitsdatum vorhanden)
        // (gleiche Bedingung wie in payments.php: Feld leer = FRST, siehe SequenceType)
        if ((string) $user->getValue('SEQUENCETYPE' . $orgId) === SequenceType::STORED_FIRST
            && strlen((string) $user->getValue('DUEDATE' . $orgId)) !== 0) {
            $user->setValue('SEQUENCETYPE' . $orgId, SequenceType::RECURRING);
        }

        // falls Daten von einer Mandatsaenderung vorhanden sind, diese loeschen
        foreach (array('ORIG_MANDATEID' . $orgId, 'ORIG_IBAN', 'ORIG_DEBTOR_AGENT') as $field) {
            if (strlen((string) $user->getValue($field)) !== 0) {
                $user->setValue($field, '');
            }
        }

        // das Faelligkeitsdatum loeschen (wird nicht mehr gebraucht, da ja bezahlt)
        if (strlen((string) $user->getValue('DUEDATE' . $orgId)) !== 0) {
            $user->setValue('DUEDATE' . $orgId, '');
        }

        return true;
    }

    /**
     * Removes the payment date of the membership fee, but only if it is the expected date,
     * e.g. the date of the payment that was returned
     *
     * Like the page payments.php it only clears PAID<orgId>; due date, sequence type and the
     * data of a mandate change are not restored.
     *
     * @param User   $user             User object, already read; it is changed but not saved
     * @param int    $orgId            Id of the organization whose profile fields are used
     * @param string $expectedPaidDate Payment date that may be removed, in the format Y-m-d
     * @return bool true if the payment date was removed, false if no payment date is set
     *              or it differs from $expectedPaidDate
     */
    public static function markUnpaid(User $user, int $orgId, string $expectedPaidDate): bool
    {
        $paidDate = self::getPaidDate($user, $orgId);
        if ($paidDate === '' || $paidDate !== $expectedPaidDate) {
            return false;
        }

        $user->setValue('PAID' . $orgId, '');
        return true;
    }

    /**
     * Saves the user after markPaid() or markUnpaid()
     *
     * The change history of Admidio is written if it is enabled. If $suppressNotification is true,
     * the changes of this user are removed from the notification about profile changes after saving
     * (the changes are only recorded when they are saved, so they have to be removed afterwards).
     *
     * @param User $user                 User object to save
     * @param bool $suppressNotification Keep the changes out of the notification about profile changes (default)
     * @return void
     * @throws \Admidio\Infrastructure\Exception
     */
    public static function saveUser(User $user, bool $suppressNotification = true): void
    {
        global $gChangeNotification;

        $user->save();

        if ($suppressNotification && isset($gChangeNotification)) {
            $gChangeNotification->clearChanges((int) $user->getValue('usr_id'));
        }
    }
}
