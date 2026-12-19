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
 * The service only changes the values of the user object and does not call save().
 * The caller decides when to save and therefore also whether the change history
 * and the notifications about profile changes are written.
 */
namespace AdmidioPlugin\MembershipFee\Service;

use Admidio\Users\Entity\User;

class PaymentService
{
    /**
     * Marks the membership fee of the user as paid in the profile fields of the organization
     *
     * - sets PAID<orgId> to the given date
     * - sets SEQUENCETYPE<orgId> to RCUR if it is still FRST (empty) and the fee was collected
     *   by direct debit, i.e. DUEDATE<orgId> is set
     * - clears the data of a mandate change (ORIG_MANDATEID<orgId>, ORIG_IBAN, ORIG_DEBTOR_AGENT)
     * - clears DUEDATE<orgId>
     *
     * @param User   $user      User object, already read; it is changed but not saved
     * @param int    $orgId     Id of the organization whose profile fields are used
     * @param string $paidDate  Payment date in the format of the profile field (as payments.php passes it)
     * @param bool   $overwrite If false (default) nothing is changed when a payment date already exists
     * @return bool true if the user object was changed, false if a payment date already existed
     *              and $overwrite is false
     */
    public static function markPaid(User $user, int $orgId, string $paidDate, bool $overwrite = false): bool
    {
        if (!$overwrite && strlen((string) $user->getValue('PAID' . $orgId)) !== 0) {
            return false;
        }

        $user->setValue('PAID' . $orgId, $paidDate);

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
}
