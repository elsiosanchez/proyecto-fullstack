<?php
// utils/Validator.php
class Validator {
    public static function validate($data, $rules) {
        $errors = [];
        foreach ($rules as $field => $rule) {
            $ruleset = explode('|', $rule);
            foreach ($ruleset as $r) {
                if (!isset($data[$field]) && $r === 'required') {
                    $errors[$field][] = "The $field field is required.";
                } elseif (isset($data[$field])) {
                    if ($r === 'email' && !filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
                        $errors[$field][] = "The $field must be a valid email address.";
                    }
                    if (strpos($r, 'min:') === 0) {
                        $length = substr($r, 4);
                        if (strlen($data[$field]) < $length) {
                            $errors[$field][] = "The $field must be at least $length characters.";
                        }
                    }
                }
            }
        }
        return $errors;
    }
}
