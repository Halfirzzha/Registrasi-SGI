<?php declare(strict_types = 1);

// osfsl-/Users/halfirzzha/Documents/VStudio/Local-Code/Master/PortalPro-SGI/vendor/composer/../filament/forms/src/Components/Concerns/HasFooterActions.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Filament\Forms\Components\Concerns\HasFooterActions
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-61e07f802d03ffbb19ad42b3c7d0de47073c98e7921a29027bfc2c6d60dc51a8-8.4.1-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
        'filename' => '/Users/halfirzzha/Documents/VStudio/Local-Code/Master/PortalPro-SGI/vendor/composer/../filament/forms/src/Components/Concerns/HasFooterActions.php',
      ),
    ),
    'namespace' => 'Filament\\Forms\\Components\\Concerns',
    'name' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
    'shortName' => 'HasFooterActions',
    'isInterface' => false,
    'isTrait' => true,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 10,
    'endLine' => 60,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
      0 => 'Filament\\Support\\Concerns\\HasFooterActionsAlignment',
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'cachedFooterActions' => 
      array (
        'declaringClassName' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
        'implementingClassName' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
        'name' => 'cachedFooterActions',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
          'data' => 
          array (
            'types' => 
            array (
              0 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'array',
                  'isIdentifier' => true,
                ),
              ),
              1 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'null',
                  'isIdentifier' => true,
                ),
              ),
            ),
          ),
        ),
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 17,
            'endLine' => 17,
            'startTokenPos' => 49,
            'startFilePos' => 353,
            'endTokenPos' => 49,
            'endFilePos' => 356,
          ),
        ),
        'docComment' => '/**
 * @var array<Action> | null
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 17,
        'endLine' => 17,
        'startColumn' => 5,
        'endColumn' => 49,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'footerActions' => 
      array (
        'declaringClassName' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
        'implementingClassName' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
        'name' => 'footerActions',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 22,
            'endLine' => 22,
            'startTokenPos' => 62,
            'startFilePos' => 449,
            'endTokenPos' => 63,
            'endFilePos' => 450,
          ),
        ),
        'docComment' => '/**
 * @var array<Action | Closure>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 22,
        'endLine' => 22,
        'startColumn' => 5,
        'endColumn' => 40,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
    ),
    'immediateMethods' => 
    array (
      'footerActions' => 
      array (
        'name' => 'footerActions',
        'parameters' => 
        array (
          'actions' => 
          array (
            'name' => 'actions',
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
            'startLine' => 27,
            'endLine' => 27,
            'startColumn' => 35,
            'endColumn' => 48,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'static',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param  array<Action | Closure>  $actions
 */',
        'startLine' => 27,
        'endLine' => 35,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Filament\\Forms\\Components\\Concerns',
        'declaringClassName' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
        'implementingClassName' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
        'currentClassName' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
        'aliasName' => NULL,
      ),
      'getFooterActions' => 
      array (
        'name' => 'getFooterActions',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return array<Action>
 */',
        'startLine' => 40,
        'endLine' => 43,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Filament\\Forms\\Components\\Concerns',
        'declaringClassName' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
        'implementingClassName' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
        'currentClassName' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
        'aliasName' => NULL,
      ),
      'cacheFooterActions' => 
      array (
        'name' => 'cacheFooterActions',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return array<Action>
 */',
        'startLine' => 48,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Filament\\Forms\\Components\\Concerns',
        'declaringClassName' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
        'implementingClassName' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
        'currentClassName' => 'Filament\\Forms\\Components\\Concerns\\HasFooterActions',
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