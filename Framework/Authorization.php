<?php

namespace Framework;

use Framework\Session;

class Authorization
{
    /**
     * Check if the current logged in user  owns a resource
     * 
     * @return bool
     */
    public static function isOwner($resourceId){
        $sessionUser = Session::get('user');

        if ($sessionUser !== null and isset ($sessionUser['id']) ){
            $sessionUserId = (int)$sessionUser['id'];

            return $sessionUserId == $resourceId;
        }

        return false;
    }
}