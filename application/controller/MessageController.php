<?php

class MessageController extends Controller
{
    public function index()
    {
        $this->View->render('message/index');
    }
}