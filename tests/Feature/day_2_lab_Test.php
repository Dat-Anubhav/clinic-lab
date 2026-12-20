<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\RiskScoreCalculator;
use App\Services\DefaultRiskScoreCalculator;

class day_2_lab_test extends TestCase
{
    public function test_api_health_returns_ok_json()
    {
        $this->getjson('/api/health')
            ->assertok() // assertok() and assertstatus(200) does the same thing In Laravel's source code, assertOk() is literally just a one-line wrapper that calls assertStatus(200): 200 means right page is opened 
            ->assertExactJson([
                'status' => 'ok',
            ]);
    }

    public function test_response_contains_request_id_header()
    {
        // Sends a simulated GET request to the '/api/health' endpoint
        $response = $this->get('/api/health');
        
        // // Asserts the response status is 200 OK and the 'X-Request-ID' header exists
        $response->assertOk()->assertHeader('X-Request-ID');

        // Asserts that the 'X-Request-ID' header is not empty
        $this->assertNotEmpty($response->headers->get('X-Request-ID'));
    }

    public function test_member_show_route_returns_expected_json_structure_and_risk_score():void // void When placed after the parentheses of a function or method, it tells PHP that the function simply executes its code and finishes without sending any data back to whatever called it.
    {
        $this->getjson('/members/42')
            ->assertOk()
            ->assertJson([
                'id' => 42,
                'name' => 'Member 42',
                'email' => 'member42@example.com',
                'age' => 50,
                'status' => 'active',
                'statusLabel' => 'Active Member',
                'riskScore' => 35,
            ]);
    }

    public function test_member_show_route_with_invalid_id_returns_404():void
    {
        $this->getjson('/members/invalid-id')
            ->assertNotFound();
    }

    public function test_risk_score_calculator_is_bound_in_container():void
    {
        $this->assertInstanceOf(DefaultRiskScoreCalculator::class,
            $this->app->make(RiskScoreCalculator::class)
        );
    }
}
