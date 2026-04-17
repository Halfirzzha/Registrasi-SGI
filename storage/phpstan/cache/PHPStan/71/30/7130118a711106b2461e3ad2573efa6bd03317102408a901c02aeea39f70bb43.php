<?php declare(strict_types = 1);

// osfsl-/Users/halfirzzha/Documents/VStudio/Local-Code/Master/PortalPro-SGI/vendor/composer/../laravel/octane/src/Concerns/ProvidesConcurrencySupport.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Laravel\Octane\Concerns\ProvidesConcurrencySupport
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-04df2b738b3dd0f527d5b675b3f63d20713bbf8b7b388b677251a5bd76d23e47-8.4.1-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Laravel\\Octane\\Concerns\\ProvidesConcurrencySupport',
        'filename' => '/Users/halfirzzha/Documents/VStudio/Local-Code/Master/PortalPro-SGI/vendor/composer/../laravel/octane/src/Concerns/ProvidesConcurrencySupport.php',
      ),
    ),
    'namespace' => 'Laravel\\Octane\\Concerns',
    'name' => 'Laravel\\Octane\\Concerns\\ProvidesConcurrencySupport',
    'shortName' => 'ProvidesConcurrencySupport',
    'isInterface' => false,
    'isTrait' => true,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 12,
    'endLine' => 51,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'concurrently' => 
      array (
        'name' => 'concurrently',
        'parameters' => 
        array (
          'tasks' => 
          array (
            'name' => 'tasks',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'array',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 24,
            'endLine' => 24,
            'startColumn' => 34,
            'endColumn' => 45,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'waitMilliseconds' => 
          array (
            'name' => 'waitMilliseconds',
            'default' => 
            array (
              'code' => '3000',
              'attributes' => 
              array (
                'startLine' => 24,
                'endLine' => 24,
                'startTokenPos' => 62,
                'startFilePos' => 788,
                'endTokenPos' => 62,
                'endFilePos' => 791,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'int',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 24,
            'endLine' => 24,
            'startColumn' => 48,
            'endColumn' => 75,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Concurrently resolve the given callbacks via background tasks, returning the results.
 *
 * Results will be keyed by their given keys - if a task did not finish, the tasks value will be "false".
 *
 * @return array
 *
 * @throws \\Laravel\\Octane\\Exceptions\\TaskException
 * @throws \\Laravel\\Octane\\Exceptions\\TaskTimeoutException
 */',
        'startLine' => 24,
        'endLine' => 31,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Laravel\\Octane\\Concerns',
        'declaringClassName' => 'Laravel\\Octane\\Concerns\\ProvidesConcurrencySupport',
        'implementingClassName' => 'Laravel\\Octane\\Concerns\\ProvidesConcurrencySupport',
        'currentClassName' => 'Laravel\\Octane\\Concerns\\ProvidesConcurrencySupport',
        'aliasName' => NULL,
      ),
      'tasks' => 
      array (
        'name' => 'tasks',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Get the task dispatcher.
 *
 * @return \\Laravel\\Octane\\Contracts\\DispatchesTasks
 */',
        'startLine' => 38,
        'endLine' => 50,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Laravel\\Octane\\Concerns',
        'declaringClassName' => 'Laravel\\Octane\\Concerns\\ProvidesConcurrencySupport',
        'implementingClassName' => 'Laravel\\Octane\\Concerns\\ProvidesConcurrencySupport',
        'currentClassName' => 'Laravel\\Octane\\Concerns\\ProvidesConcurrencySupport',
        'aliasName' => NULL,
      ),
    ),
    'traitsData' => 
    array (
      'aliases' => 
      array (
      ),
      'modifiers' => 
      array (
      ),
      'precedences' => 
      array (
      ),
      'hashes' => 
      array (
      ),
    ),
  ),
));