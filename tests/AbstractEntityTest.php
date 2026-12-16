<?php

namespace Tests\Fei\Entity;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\TestCase;
use Fei\Entity\AbstractEntity;
use Fei\Entity\Exception;

class AbstractEntityTest extends TestCase
{

    public function testArrayAccessOffsetExists()
    {
        $entity = new TestEntity();

        $this->assertTrue($entity->offsetExists('field'));
        $this->assertTrue($entity->offsetExists('other_field'));
        $this->assertTrue($entity->offsetExists('otherField'));

    }

    public function testArrayAccessOffsetGet()
    {
        $entity = new TestEntity();

        $entity['field'] = 'test';
        $this->assertEquals('test', $entity['field']);

        unset($entity['field']);
        $this->assertNull($entity['field']);

        $this->assertNull($entity['non-existent-property']);


    }

    public function testArrayAccessOffsetSet()
    {
        $entity = new TestEntity();

        $entity['field'] = 'test';
        $this->assertEquals('test', $entity['field']);

        $this->expectException(Exception::class);
        $entity['non-existent-property'] = 'test';
    }

    public function testArrayAccessOffsetUnset()
    {
        $entity = new TestEntity();

        $entity['field'] = 'test';
        unset($entity['field']);
        $this->assertNull($entity['field']);


        $this->expectException(Exception::class);
        $entity['non-existent-property'] = 'test';
    }

    public function testArrayAccessOffsetUnsetOnUnknownPropertyKeepsLegacyBehaviour()
    {
        $entity = new TestEntity();

        unset($entity['non_existent_property']);

        $this->assertSame(['nonExistentProperty' => null], get_object_vars($entity));
    }

    public function testArrayAccessOffsetSetReturnsSetterResult()
    {
        $entity = new TestEntity();

        $this->assertNull($entity->offsetSet('field', 'test'));

        $fluent = new FluentTestEntity();
        $this->assertSame($fluent, $fluent->offsetSet('field', 'test'));
    }

    public function testArrayAccessOffsetExistsWithIsset()
    {
        $entity = new TestEntity();

        $this->assertTrue(isset($entity['field']));
        $this->assertFalse(isset($entity['non_existent_property']));
    }

    #[DataProvider('camelToSnakeDataProvider')]
    public function testCamelToSnakeCaseConversion($camel, $snake)
    {
        $entity = new TestEntity();

        $this->assertEquals($snake, $entity->toSnakeCase($camel));
    }

    public static function camelToSnakeDataProvider(): array
    {
        return [
            ["camelCase", "camel_case"],
            ["CamelCase", "camel_case"],
            ["camel", "camel"]
        ];
    }

    #[DataProvider('snakeToCamelDataProvider')]
    public function testSnakeToCamelCaseConversion($snake, $camel)
    {
        $entity = new TestEntity();

        $this->assertEquals($camel, $entity->toCamelCase($snake));
    }

    public static function snakeToCamelDataProvider(): array
    {
        return [
            ["snake_case", "SnakeCase"],
            ["snake", "Snake"]
        ];
    }

    public function testPropertiesMapping()
    {
        $entity = new TestEntity();

        $this->assertFalse($entity->offsetExists('legacy_name'));
        $this->assertTrue($entity->offsetExists('mapped_field'));

        $entity['legacy_name'] = 'test';
        $this->assertEquals('test', $entity['mapped_field']);

    }

    public function testEntityHydrationAndConversionToArray()
    {
        $entity = new TestEntity();
        $data = ['legacy_name' => 'x', 'field' => 'y', 'other_field' => 'z', 'legacy_boolean' => false];
        $entity->hydrate($data);

        $this->assertEquals('x', $entity['legacy_name']);
        $this->assertEquals('x', $entity['mapped_field']);
        $this->assertEquals('x', $entity['mappedField']);
        $this->assertEquals('y', $entity['field']);
        $this->assertEquals('z', $entity['other_field']);
        $this->assertEquals(false, $entity['legacy_boolean']);

        // output mapped array
        $this->assertEquals($data, $entity->toArray(true));

        // output unmapped array
        $unmappedExpectedData = $data;
        $unmappedExpectedData['mapped_field'] = $data['legacy_name'];
        $unmappedExpectedData['boolean_field'] = $data['legacy_boolean'];
        unset($unmappedExpectedData['legacy_name']);
        unset($unmappedExpectedData['legacy_boolean']);
        $this->assertEquals($unmappedExpectedData, $entity->toArray());
    }

    #[Depends('testEntityHydrationAndConversionToArray')]
    public function testHydrationFromArrayObject()
    {
        $entity = new TestEntity();
        $data = new \ArrayObject(
            ['legacy_name' => 'x', 'field' => 'y', 'other_field' => 'z', 'legacy_boolean' => true]
        );
        $entity->hydrate($data);
        $this->assertEquals($data->getArrayCopy(), $entity->toArray(true));

    }

    #[Depends('testEntityHydrationAndConversionToArray')]
    public function testHydrationFromIterator()
    {
        $entity = new TestEntity();
        $data = new \ArrayIterator(
            ['legacy_name' => 'x', 'field' => 'y', 'other_field' => 'z', 'legacy_boolean' => false]
        );
        $entity->hydrate($data);
        $this->assertEquals(iterator_to_array($data), $entity->toArray(true));

    }

    public function testHydrationFailsIfSourceIsNotIterable()
    {
        $entity = new TestEntity();

        $this->expectException(Exception::class);
        $entity->hydrate('this string is not iterable!');
    }

    public function testDateTimeToArray()
    {
        $entity = new TestEntity();

        $date = new \DateTime();
        $entity->setField($date);

        $this->assertEquals(
            [
                'field' => $date->format('c'),
                'other_field' => null,
                'mapped_field' => null,
                'boolean_field' => null
            ],
            $entity->toArray()
        );
    }
}


class TestEntity extends AbstractEntity
{

    protected $field;
    protected $otherField;
    protected $mappedField;
    protected $booleanField;

    protected $mapping = [
        'legacy_name' => 'mapped_field',
        'legacy_boolean' => 'boolean_field',
    ];

    /**
     * @return mixed
     */
    public function getField()
    {
        return $this->field;
    }

    /**
     * @param mixed $field
     */
    public function setField($field)
    {
        $this->field = $field;
    }

    /**
     * @return mixed
     */
    public function getOtherField()
    {
        return $this->otherField;
    }

    /**
     * @param mixed $otherField
     */
    public function setOtherField($otherField)
    {
        $this->otherField = $otherField;
    }

    /**
     * @return mixed
     */
    public function getMappedField()
    {
        return $this->mappedField;
    }

    /**
     * @param mixed $mappedField
     */
    public function setMappedField($mappedField)
    {
        $this->mappedField = $mappedField;
    }

    /**
     * @return mixed
     */
    public function isBooleanField()
    {
        return $this->booleanField;
    }

    /**
     * @param mixed $booleanField
     */
    public function setBooleanField($booleanField)
    {
        $this->booleanField = $booleanField;
    }
}

class FluentTestEntity extends AbstractEntity
{
    protected $field;

    public function getField()
    {
        return $this->field;
    }

    public function setField($field)
    {
        $this->field = $field;

        return $this;
    }
}
