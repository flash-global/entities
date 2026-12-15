<?php

    namespace Tests\Fei\Entity\Validator;

    use PHPUnit\Framework\TestCase;
    use Fei\Entity\EntityInterface;
    use Fei\Entity\Validator\AbstractValidator;

    class ValidatorTest extends TestCase
    {

        public function testErrorAddition()
        {
            $validator = new TestValidator();

            $validator->addError('attr', 'msg');

            $this->assertSame(['attr' => ['msg']], $validator->getErrors());

        }


        public function testErrorsToStringConversion()
        {
            $validator = new TestValidator();
            $validator->addError('attribute', 'message')
                      ->addError('otherAttribute', 'otherMessage')
                      ->addError('otherAttribute', 'anotherMessage')
            ;

            $this->assertEquals('attribute: message; otherAttribute: otherMessage, anotherMessage', $validator->getErrorsAsString());

        }
    }

    // HELPERS

    class TestValidator extends AbstractValidator
    {
        public function validate(EntityInterface $entity)
        {
            return true;
        }

    }
