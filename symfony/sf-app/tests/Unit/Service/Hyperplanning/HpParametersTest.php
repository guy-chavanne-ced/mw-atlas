<?php

namespace App\tests\Unit\Service\Hyperplanning;

use App\Service\Hyperplanning\HpParameters;
use App\Service\Hyperplanning\Model\HpYearParametersModel;
use Monolog\Test\TestCase;

class HpParametersTest extends TestCase
{
    public function testSetParameters(): void
    {
        $parameters = [
            'key1' => [
                'key11' => 'value11',
                'key12' => 'value12',
                'key13' => 'value13',
            ],
            'key2' => [
                'key21' => 'value21',
            ],
            'key3' => 'value3',
            'key4' => 'value4',
            'key5' => [
                'key51' => [
                    'key511' => 'value511',
                    'key512' => 'value512',
                ],
                'key521' => 'value521',
            ],
        ];
        $hpParameters = (new HpParameters())->setParameters($parameters);
        $reflexion = new \ReflectionClass($hpParameters);
        $property = $reflexion->getProperty('parameters');

        $this->assertEquals($parameters, $property->getValue($hpParameters));
    }

    public function testGetParametersByYearName(): void
    {
        $parameters = [
            '2425' => [
                'HP_HOST' => 'HP_HOST_2425',
                'HP_WSDL' => 'HP_WSDL_2425',
                'HP_LOGIN' => 'HP_LOGIN_2425',
                'HP_PWD' => 'HP_PWD_2425',
                'HP_COURSE' => 'HP_COURSE_2425',
            ],
            '2526' => [
                'HP_HOST' => 'HP_HOST_2526',
                'HP_WSDL' => 'HP_WSDL_2526',
                'HP_LOGIN' => 'HP_LOGIN_2526',
                'HP_PWD' => 'HP_PWD_2526',
                'HP_COURSE' => 'HP_COURSE_2526',
            ],
        ];
        $hpParameters = (new HpParameters())->setParameters($parameters);

        $this->assertEquals(
            new HpYearParametersModel('HP_HOST_2425', 'HP_WSDL_2425', 'HP_LOGIN_2425', 'HP_PWD_2425', 'HP_COURSE_2425'),
            $hpParameters->getParametersByYearName('2425')
        );
        $this->assertEquals(
            new HpYearParametersModel('HP_HOST_2526', 'HP_WSDL_2526', 'HP_LOGIN_2526', 'HP_PWD_2526', 'HP_COURSE_2526'),
            $hpParameters->getParametersByYearName('2526')
        );
    }

    public function testExceptionOnGetParametersByYearName(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $parameters = [
            '2425' => [
                'HP_HOST_2425' => 'HP_HOST_2425',
                'HP_WSDL' => 'HP_WSDL_2425',
                'HP_LOGIN' => 'HP_LOGIN_2425',
                'HP_PWD' => 'HP_PWD_2425',
                'HP_COURSE' => 'HP_COURSE_2425',
            ],
            '2526' => [
                'HP_HOST_2526' => 'HP_HOST_2526',
                'HP_WSDL' => 'HP_WSDL_2526',
                'HP_LOGIN' => 'HP_LOGIN_2526',
                'HP_PWD' => 'HP_PWD_2526',
                'HP_COURSE' => 'HP_COURSE_2526',
            ],
        ];
        $hpParameters = (new HpParameters())->setParameters($parameters);

        $hpParameters->getParametersByYearName('unknownYear');
    }
}
