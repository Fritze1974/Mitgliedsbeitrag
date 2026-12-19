<?php
/**
 ***********************************************************************************************
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 ***********************************************************************************************
 */

/**
 * @class SequenceType
 * @brief Sequence types of a SEPA direct debit and how they are stored in the profile field SEQUENCETYPE<orgId>
 *
 * The profile field stores the first direct debit (FRST) as an empty value.
 * All other sequence types are stored as they are. This class is the only place
 * that knows this rule; pages and services use effective() and toStored().
 */
namespace AdmidioPlugin\MembershipFee\Service;

class SequenceType
{
    public const FIRST = 'FRST';
    public const RECURRING = 'RCUR';
    public const FINAL = 'FNAL';
    public const ONE_OFF = 'OOFF';

    /**
     * Value stored in the profile field for a first direct debit
     */
    public const STORED_FIRST = '';

    /**
     * Returns all sequence types in the order used by the pages
     * @return array<int,string>
     */
    public static function all(): array
    {
        return array(self::FIRST, self::RECURRING, self::FINAL, self::ONE_OFF);
    }

    /**
     * Returns the sequence type that applies to a stored value; an empty value means FRST
     * @param mixed $storedValue Content of the profile field SEQUENCETYPE<orgId>
     * @return string
     */
    public static function effective($storedValue): string
    {
        return empty($storedValue) ? self::FIRST : (string) $storedValue;
    }

    /**
     * Returns the value to store in the profile field for a sequence type; FRST is stored as an empty value
     * @param string $sequenceType
     * @return string
     */
    public static function toStored(string $sequenceType): string
    {
        return ($sequenceType === self::FIRST) ? self::STORED_FIRST : $sequenceType;
    }

    /**
     * Returns true if the stored value means a first direct debit
     * @param mixed $storedValue Content of the profile field SEQUENCETYPE<orgId>
     * @return bool
     */
    public static function isFirst($storedValue): bool
    {
        return self::effective($storedValue) === self::FIRST;
    }
}
