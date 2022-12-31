<?php

namespace App\Services;

class UserService
{
    public function deleteUserById(string $id) {
        $user = User::find($id);
        if (!$user) {
            throw new InvalidUserException($id);
        }

        $user->delete();
        return true;
    }

    public function deleteUserByEmail(string $email) {
        $user = User::where('email', $email)->first();
        if (!$user) {
            throw new InvalidUserException(null, $email);
        }

        $user->delete();
        return true;
    }

    public function deleteUserByUsername(string $username) {
        $user = User::where('username', $username)->first();
        if (!$user) {
            throw new InvalidUserException(null, $username);
        }

        $user->delete();
        return true;
    }
}
