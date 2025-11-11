<?php

namespace App\Services;

use App\Models\Customer;

class CustomerService
{
    /**
     * @param string $name
     * @param string $email
     * @param string $phone
     * @return Customer|null
     */
    public static function create(string $name, string $email, string $phone): ?Customer
    {
        $customer = new Customer();
        $customer->name = $name;
        $customer->email = $email;
        $customer->phone = $phone;
        return $customer->save() ? $customer : null;
    }

    public static function getCustomer(string $email, string $phone): ?Customer
    {
        return Customer::where('email', $email)
            ->orWhere('phone', $phone)
            ->first();
    }
}
