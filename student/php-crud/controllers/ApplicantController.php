<?php

namespace Controllers;

use Models\Applicant;
require_once __DIR__ . '/../models/Applicant.php'; 

class ApplicantController
{
    public function register($firstName, $lastName, $age, $address, $academicBackground, $financialStatus, $educationalLevel, $email, $password)
    {
        $applicant = new Applicant();
        return $applicant->register($firstName, $lastName, $age, $address, $academicBackground, $financialStatus, $educationalLevel, $email, $password);
    }
    
    public function getApplicants()
    {
        $applicant = new Applicant();
        return $applicant->getApplicant();
    }
    
    public function updateApplicant($id, $firstName, $lastName, $age, $address, $academicBackground, $financialStatus, $educationalLevel, $email)
    {
        $applicant = new Applicant();
        return $applicant->editApplicant($id, $firstName, $lastName, $age, $address, $academicBackground, $financialStatus, $educationalLevel, $email);
    }
    
    public function deleteApplicant($id)
    {
        $applicant = new Applicant();
        return $applicant->deleteApplicant($id);
    }
    
    public function login($email, $password)
    {
        $applicant = new Applicant();
        return $applicant->login($email, $password);
    }
    
    public function hasDuplicateEmail($email)
    {
        $applicant = new Applicant();
        return $applicant->hasDuplicateEmail($email);
    }
    
    public function getApplicantById($id)
    {
        $applicant = new Applicant();
        return $applicant->getApplicantById($id);
    }
}