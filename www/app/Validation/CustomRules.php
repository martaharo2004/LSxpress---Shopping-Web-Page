<?php

namespace App\Validation;

use App\Models\user_Model;

class CustomRules
{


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

    public function check_password_requirements(string $password): bool {
        return (preg_match('/[A-Z]/', $password) && preg_match('/[a-z]/', $password) && preg_match('/[0-9]/', $password));
    }

    public function check_passwords_matching(string $repeated_Password, string $original_Password): bool {
        echo("Original: [" . $original_Password . "]");
        echo("Repeated: [" . $repeated_Password . "]");
        //error_log("Lengths: " . strlen($original_Password) . " vs " . strlen($repeated_Password));
        return $original_Password === $repeated_Password;
    }

    public function check_money_limits($money): bool {

        if (empty($money) || $money === null) {
            return true;
        }

        $max = (float) 2000.0;
        $min = (float) 0.0;

        $money = (float) $money;

        return ($money >= $min && $money <= $max);
    }

    public function check_money_number($money) {
        if (empty($money) || $money === null) {
            return true;
        }
        return is_numeric($money);
    }

    public function check_user(string $email) {
        $model = new user_Model();
        return (bool) $model->where('email', $email)->countAllResults();
    }

    public function check_password(string $password, string $fields, array $data): bool {
        if (!isset($data['email'])) {
            return false;
        }

        $model = new User_Model();
        $user = $model->where('email', $data['email'])->first();

        return $user && password_verify($password, $user['password']);
    }
}
