<?php

namespace App\Core\DI;

use App\Core\Exception\ReflectionException as DIReflectionException;
use App\Core\Interface\IRequest;
use App\Core\Reflect\AttributeReader;
use Exception;
use ReflectionClass;
use ReflectionObject;

class Reflection
{
    /**
     * @throws DIReflectionException
     */
    public function createObject($className): mixed
    {
        if (isset(Container::getInstances()[$className])) {
            return Container::getInstances()[$className];
        }

        try {
            $reflectionClass = new ReflectionClass($className);

            if ($constructor = $reflectionClass->getConstructor()) {
                $parameters = $constructor->getParameters();
                $params = [];

                foreach ($parameters as $parameter) {
                    $params[] = $this->createObject($parameter->getType()->getName());
                }

                return $reflectionClass->newInstanceArgs($params);
            }

            return $reflectionClass->newInstanceWithoutConstructor();
        } catch (Exception $e) {
            throw new DIReflectionException($e->getMessage());
        }
    }

    /**
     * @throws DIReflectionException
     */
    public function handleMethod(mixed $object, string $methodName, AttributeReader $attributeReader): mixed
    {
        $reflectionObject = new ReflectionObject($object);

        if (!$reflectionObject->hasMethod($methodName)) {
            throw new DIReflectionException();
        }

        try {
            /** @var IRequest $request */
            $request = Container::getInstance()->get(IRequest::class);
            $requestParams = $request->getPathParameters();
            $method = $reflectionObject->getMethod($methodName);

            if ($parameters = $method->getParameters()) {
                $params = [];

                foreach ($parameters as $parameter) {
                    $parameterName = $parameter->getName();

                    if ($requestParams && isset($requestParams[$parameterName])) {
                        $params[] = $requestParams[$parameterName];
                    } else {
                        $readResult = $attributeReader->readParameter($parameter, $request);

                        if ($readResult !== [] && isset($readResult[$parameterName])) {
                            $params[] = $readResult[$parameterName];
                        } else {
                            $params[] = $this->createObject($parameter->getType()->getName());
                        }
                    }
                }

                return $method->invokeArgs($object, $params);
            } else {
                return $method->invoke($object);
            }
        } catch (Exception $e) {
            throw new DIReflectionException($e->getMessage());
        }
    }
}
