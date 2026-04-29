<?php

function lireUsers() {
    return json_decode(file_get_contents(__DIR__ . "/../data/utilisateurs.json"), true);
}

function verifierLogin($username, $password) {

    $users = lireUsers();

    foreach ($users as $u) {
        if ($u['username'] == $username && $u['password'] == $password) {
            return true;
        }
    }

    return false;
}