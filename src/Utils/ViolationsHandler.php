<?php

namespace App\Utils;

use Symfony\Component\Validator\ConstraintViolationListInterface;

class ViolationsHandler
{
    public function getErrorMessages(ConstraintViolationListInterface $errors): array
    {
        $errorMessages = [];
        foreach ($errors as $error) {
            $errorMessages[$error->getPropertyPath()] = $error->getMessage();
        }

        return $errorMessages;
    }
}
