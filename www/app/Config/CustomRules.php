<?php

namespace App\Validation;

/**
 * Here are all the custom rules made for the web. These are mainly applied for the sign up and sign in. Validating if
 * the inputs of the user are valid for the requisites of each input.
 */
class CustomRules {

    /**
     * Function that checks if the introduced email has one of the permitted domains. If the email has one of those
     * domains the result would be true.
     *
     * @param string $email
     * @return bool
     */
    public function check_email_domain(string $email): bool {
        //Domains permitted by the app.
        $permitted_Domains = [
            'students.salle.url.edu',
            'ext.salle.url.edu',
            'salle.url.edu'
        ];

        $email_Domain = substr(strrchr($email, '@'), 1);
        $is_Valid = in_array($email_Domain, $permitted_Domains, true);

        return $is_Valid;
    }

    /**
     * Function that checks if the introduced email is present on the database, the lower or upper case don't mind in
     * this comparison. If there is any coincidence the method will return a true.
     *
     * @param string $email
     * @param array $registered_Emails
     * @return bool
     */
    public function check_email_registered(string $email, array $registered_Emails): bool {
        $email = strtolower($email);
        $lowercase_Emails = array_map('strtolower', $registered_Emails);

        return in_array($email, $lowercase_Emails, true);
    }

    /**
     * This method checks if the introduced password follows some criteria. Like containing at least one of the
     * following an upper case, a lower case and number. It returns true if all conditions are accomplished.
     *
     * @param string $password
     * @return bool
     */
    public function check_password_requirements(string $password): bool {
        return (preg_match('/[A-Z]/', $password) && preg_match('/[a-z]/', $password) && preg_match('/[0-9]/', $password));
    }

    /**
     * Method that checks if the two provided passwords by the user are identical. They must be exact so, lower and upper
     * case affect the result and also must be the same type.
     *
     * @param string $password
     * @param string $repeated_Password
     * @return bool
     */
    public function check_passwords_matching(string $password, string $repeated_Password): bool {
        return $password === $repeated_Password;
    }

    /**
     * Function that is used to compare the money introduced by the user with the limits. Maximum being 2000 and minimum
     * 0 if it is not on these limits the quantity would not be valid. The method only returns true if the money is
     * between  the limits.
     *
     * @param float $money
     * @return bool
     */
    public function check_money_limits(float $money): bool {
        $max = (float) 2000.0;
        $min = (float) 0.0;

        return ($money >= $min && $money <= $max);
    }
}
