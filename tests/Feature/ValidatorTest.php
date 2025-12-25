<?php

namespace Tests\Feature;

use App\Rules\RegistrationRule;
use App\Rules\Uppercase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\In;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ValidatorTest extends TestCase
{
    public function testValidator(){
        $data = [
            'username' => 'admin',
            'password' => 'admin123'
        ];
        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        $validator = Validator::make($data, $rules);
        $this->assertFalse($validator->fails());
        $this->assertTrue($validator->passes());
        $this->assertNotNull($validator);
    }
    public function testErrorMessage(){
        $data = [
            'username' => '',
            'password' => 'admin123'
        ];
        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        $message = $validator->getMessageBag();
        Log::info($message->toJson(JSON_PRETTY_PRINT));
    }
    public function testValidationException(){
        $data = [
            'username' => '',
            'password' => ''
        ];
        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];
        $validator = Validator::make($data, $rules);

        try{
            $validator->validate();
            $this->fail('ValidationException not thrown');
        } catch (ValidationException $e){
            $this->assertNotNull($e->validator);
            $message = $e->validator->errors();
            Log::info($message->toJson(JSON_PRETTY_PRINT));
        }
    }
    public function testValidationMultipleRules(){
       $data = [
            'username' => 'admin',
            'password' => 'rahasia123rahasia123rahasia123rahasia123rahasia123rahasia123rahasia123rahasia123rahasia123rahasia123rahasia123'
        ];
        $rules = [
            'username' => 'required|email|max:100',
            'password' => ['required', 'min:6', 'max:100']
        ];
        $validator = Validator::make($data, $rules);

        $this->assertTrue($validator->fails());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }
    public function testValidData(){
        $data = [
            'username' => 'admin@gmail.com',
            'password' => 'admin123',
            "admin" => true,
            "others" => 'xxx'
        ];
        $rules = [
            'username' => 'required|email|max:100',
            'password' => 'required|min:6|max:100'
        ];
        $validator = Validator::make($data, $rules);
        try{
            $result = $validator->validate();
            $this->assertNotNull($result);
            Log::info(json_encode($result, JSON_PRETTY_PRINT));
        } catch (ValidationException $e){
            $this->fail($e->getMessage());
        }
    }
     public function testValidationCustomMessage(){
       $data = [
            'username' => 'admin',
            'password' => 'rah'
        ];
        $rules = [
            'username' => 'required|email|max:100',
            'password' => ['required', 'min:6', 'max:100']
        ];
        $validator = Validator::make($data, $rules);

        $this->assertTrue($validator->fails());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }
    public function testValidationSetLocalization(){
        App::setLocale('id');
       $data = [
            'username' => 'admin',
            'password' => 'rah'
        ];
        $rules = [
            'username' => 'required|email|max:100',
            'password' => ['required', 'min:6', 'max:100']
        ];
        $validator = Validator::make($data, $rules);

        $this->assertTrue($validator->fails());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }
    public function testValidationInlineMessage(){
       $message = [
        "required" => ":attribute harus diisi.",
        "email" => ":attribute tidak diterima. Hanya menerima alamat email sebagai username",
        "max" => ":attribute harus kurang dari atau sama dengan :max.",
        "min" => ":attribute harus lebih dari atau sama dengan :min.",
       ];
       $data = [
            'username' => 'admin',
            'password' => 'rah'
        ];
        $rules = [
            'username' => 'required|email|max:100',
            'password' => ['required', 'min:6', 'max:100']
        ];
        $validator = Validator::make($data, $rules, $message);

        $this->assertTrue($validator->fails());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }
    public function testAdditionalValidation(){
        $data = [
            'username' => 'admin@gmail.com',
            'password' => 'admin@gmail.com'
        ];
        $rules = [
            'username' => 'required|email|max:100',
            'password' => ['required', 'min:6', 'max:100']
        ];
        $validation = Validator::make($data, $rules);
        $validation->after(function(\Illuminate\Validation\Validator $validator){
            $data = $validator->getData();
            if($data['username'] === $data['password']){
                $validator->errors()->add('password', 'Password tidak boleh sama dengan username');
            }
        });
        $this->assertNotNull($validation);
        $this->assertTrue($validation->fails());
        $message = $validation->errors();
        Log::info($message->toJson(JSON_PRETTY_PRINT));
    }
    public function testCustomRule(){
        App::setLocale('id');
        $data = [
            "username" => "admin",
            "password" => "admin123"
        ];
        $rules = [
            "username" => ["required", "email", "max:100", new Uppercase()],
            "password" => ["required", "min:6", "max:100"]
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }
    public function testCustomRuleAllData(){
        App::setLocale('id');
        $data = [
            "username" => "admin",
            "password" => "admin"
        ];
        $rules = [
            "username" => ["required", "email", "max:100", new Uppercase()],
            "password" => ["required", "min:6", "max:100", new RegistrationRule()]
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }
    public function testCustomFunctionRule(){
        $data = [
            "username" => "admin",
            "password" => "admin"
        ];
        $rules = [
            "username" => ["required", "email", "max:100", function($attribute, $value, $fail){
                if(strtoupper($value) !== $value){
                    $fail("Huruf $attribute harus berupa HURUF KAPITAL.");
                }
            }],
            "password" => ["required", "min:6", "max:100", new RegistrationRule()]
        ];
        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }
    public function testRuleClass(){
        $data = [
            "username" => "admin",
            "password" => "admin"
        ];
        $rules = [
            "username" => ["required", new In(["Earl", "Dev", "Phantomhive"])],
            "password" => ["required", Password::min(6)->max(50)->letters()->numbers()->symbols()]
        ];
        $validator = Validator::make($data, $rules);    
        $this->assertTrue($validator->fails());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }
    public function testNestedArray(){
        $data = [
            "name" => [
                "firstName" => "Earl",
                "lastName" => "Dev"
            ],
            "address" => [
                "city" => "Jakarta",
                "country" => "Indonesia"
            ]
        ];
        $rules = [
            "name.firstName" => ["required", "max:100"],
            "name.lastName" => ["required", "max:100"],
            "address.city" => ["required", "max:100"],
            "address.country" => ["required", "max:100"]
        ];
        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->passes());
    }
    public function testIndexedArrayValidation(){
        $data = [
            "name" => [
                "firstName" => "Earl",
                "lastName" => "Dev"
            ],
            "address" => [
                [
                    "city" => "Jakarta",
                    "country" => "Indonesia"
                ],
                [
                    "city" => "Lampung",
                    "country" => "Indonesia"
                ]
            ]
        ];
        $rules = [
            "name.firstName" => ["required", "max:100"],
            "name.lastName" => ["required", "max:100"],
            "address.*.city" => ["required", "max:100"],
            "address.*.country" => ["required", "max:100"]
        ];
        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->passes());
    }
}
