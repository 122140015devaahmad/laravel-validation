<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class FormControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function testLoginSuccess(){
        $response = $this->post('/login', [
            "username" => "admin",
            "password" => "admin"
        ]);
        Log::info($response->getContent());
        $response->assertStatus(200);
    }
    public function testLoginFailed(){
        $response = $this->post('/login', [
            "username" => "",
            "password" => ""
        ]);
        $response->assertStatus(400);
        Log::info($response->getContent());
    }
}
