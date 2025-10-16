<?php
namespace App\Services;

class ValidationService
{
    private $errors = [];
    
    public function validate($data, $rules)
    {
        $this->errors = [];
        
        foreach ($rules as $field => $fieldRules) {
            foreach ($fieldRules as $rule) {
                $this->applyRule($field, $rule, $data[$field] ?? null, $data);
            }
        }
        
        return empty($this->errors);
    }
    
    private function applyRule($field, $rule, $value, $data)
    {
        if (is_string($rule)) {
            switch ($rule) {
                case 'required':
                    if ($field === 'identity_document') {
                        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
                            $this->errors[$field][] = "The {$field} field is required.";
                        }
                    } else if (empty($value)) {
                        $this->errors[$field][] = "The {$field} field is required.";
                    }
                    break;
                    
                case 'email':
                    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $this->errors[$field][] = "The {$field} must be a valid email address.";
                    }
                    break;
                    
                case 'phone':
                    if (!preg_match('/^[0-9]{10,15}$/', $value)) {
                        $this->errors[$field][] = "The {$field} must be a valid phone number.";
                    }
                    break;
            }
        } elseif (is_array($rule)) {
            $ruleName = $rule[0];
            
            switch ($ruleName) {
                case 'min':
                    if (strlen($value) < $rule[1]) {
                        $this->errors[$field][] = "The {$field} must be at least {$rule[1]} characters.";
                    }
                    break;
                    
                case 'max':
                    if (strlen($value) > $rule[1]) {
                        $this->errors[$field][] = "The {$field} may not be greater than {$rule[1]} characters.";
                    }
                    break;
                    
                case 'matches':
                    if ($value !== ($data[$rule[1]] ?? null)) {
                        $this->errors[$field][] = "The {$field} must match the {$rule[1]}.";
                    }
                    break;
                    
                case 'file':
                    if (!isset($_FILES[$field])) {
                        $this->errors[$field][] = "The {$field} must be a valid file.";
                    } else if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
                        switch ($_FILES[$field]['error']) {
                            case UPLOAD_ERR_INI_SIZE:
                                $this->errors[$field][] = "The {$field} exceeds the maximum file size allowed by the server.";
                                break;
                            case UPLOAD_ERR_FORM_SIZE:
                                $this->errors[$field][] = "The {$field} exceeds the maximum file size allowed by the form.";
                                break;
                            case UPLOAD_ERR_PARTIAL:
                                $this->errors[$field][] = "The {$field} was only partially uploaded.";
                                break;
                            case UPLOAD_ERR_NO_FILE:
                                $this->errors[$field][] = "No file was uploaded for {$field}.";
                                break;
                            case UPLOAD_ERR_NO_TMP_DIR:
                                $this->errors[$field][] = "Missing a temporary folder for {$field}.";
                                break;
                            case UPLOAD_ERR_CANT_WRITE:
                                $this->errors[$field][] = "Failed to write {$field} to disk.";
                                break;
                            case UPLOAD_ERR_EXTENSION:
                                $this->errors[$field][] = "A PHP extension stopped the file upload for {$field}.";
                                break;
                            default:
                                $this->errors[$field][] = "Unknown error occurred with {$field}.";
                                break;
                        }
                    } else if (!in_array($_FILES[$field]['type'], $rule[1])) {
                        $this->errors[$field][] = "The {$field} must be a valid file type (JPG, PNG, or PDF).";
                    }
                    break;
            }
        }
    }
    
    public function getErrors()
    {
        return $this->errors;
    }
    
    public function getFirstError()
    {
        foreach ($this->errors as $fieldErrors) {
            if (!empty($fieldErrors)) {
                return $fieldErrors[0];
            }
        }
        return null;
    }
}
