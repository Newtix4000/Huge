<?php

/**
 * UserlistController
 * Shows a list of all users and their groups. Everybody can see it, but nobody can change something here.
 */
class UserlistController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Shows the list (same data as in the admin view)
     */
    public function index()
    {
        $this->View->render('userlist/index', array(
            'users' => UserModel::getPublicProfilesOfAllUsers())
        );
    }
}
