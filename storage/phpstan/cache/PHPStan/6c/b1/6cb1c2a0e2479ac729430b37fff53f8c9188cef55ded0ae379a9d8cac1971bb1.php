<?php declare(strict_types = 1);

// odsl-/Users/halfirzzha/Documents/VStudio/Local-Code/Master/PortalPro-SGI/app/Filament/Public/Pages/VendorRegistrationPage.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Filament\Public\Pages\VendorRegistrationPage
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.1-d07244a215c78b46e0eae887868aa33225347916495f4b6433f19b883163e82f',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'filename' => '/Users/halfirzzha/Documents/VStudio/Local-Code/Master/PortalPro-SGI/app/Filament/Public/Pages/VendorRegistrationPage.php',
      ),
    ),
    'namespace' => 'App\\Filament\\Public\\Pages',
    'name' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
    'shortName' => 'VendorRegistrationPage',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Public-facing Filament registration page for vendor / transporter onboarding.
 *
 * Uses Filament native wizard + form components, while keeping strict
 * server-side sanitization and validation before persistence.
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 39,
    'endLine' => 728,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Filament\\Pages\\Page',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
      0 => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
      1 => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
      2 => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
    ),
    'immediateConstants' => 
    array (
      'SUBMIT_RATE_LIMIT' => 
      array (
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'name' => 'SUBMIT_RATE_LIMIT',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'int',
            'isIdentifier' => true,
          ),
        ),
        'value' => 
        array (
          'code' => '2',
          'attributes' => 
          array (
            'startLine' => 45,
            'endLine' => 45,
            'startTokenPos' => 181,
            'startFilePos' => 1519,
            'endTokenPos' => 181,
            'endFilePos' => 1519,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 45,
        'endLine' => 45,
        'startColumn' => 5,
        'endColumn' => 44,
      ),
    ),
    'immediateProperties' => 
    array (
      'layout' => 
      array (
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'name' => 'layout',
        'modifiers' => 18,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => '\'filament-panels::components.layout.simple\'',
          'attributes' => 
          array (
            'startLine' => 47,
            'endLine' => 47,
            'startTokenPos' => 194,
            'startFilePos' => 1561,
            'endTokenPos' => 194,
            'endFilePos' => 1603,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 47,
        'endLine' => 47,
        'startColumn' => 5,
        'endColumn' => 82,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'view' => 
      array (
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'name' => 'view',
        'modifiers' => 18,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => '\'filament.public.pages.vendor-registration\'',
          'attributes' => 
          array (
            'startLine' => 49,
            'endLine' => 49,
            'startTokenPos' => 207,
            'startFilePos' => 1643,
            'endTokenPos' => 207,
            'endFilePos' => 1685,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 49,
        'endLine' => 49,
        'startColumn' => 5,
        'endColumn' => 80,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'shouldRegisterNavigation' => 
      array (
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'name' => 'shouldRegisterNavigation',
        'modifiers' => 18,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 51,
            'endLine' => 51,
            'startTokenPos' => 220,
            'startFilePos' => 1743,
            'endTokenPos' => 220,
            'endFilePos' => 1747,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 51,
        'endLine' => 51,
        'startColumn' => 5,
        'endColumn' => 60,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'maxContentWidth' => 
      array (
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'name' => 'maxContentWidth',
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
                  'name' => 'string',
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
          'code' => '\'7xl\'',
          'attributes' => 
          array (
            'startLine' => 53,
            'endLine' => 53,
            'startTokenPos' => 232,
            'startFilePos' => 1792,
            'endTokenPos' => 232,
            'endFilePos' => 1796,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 53,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 47,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'data' => 
      array (
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'name' => 'data',
        'modifiers' => 1,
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
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 55,
            'endLine' => 55,
            'startTokenPos' => 244,
            'startFilePos' => 1826,
            'endTokenPos' => 245,
            'endFilePos' => 1827,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 55,
        'endLine' => 55,
        'startColumn' => 5,
        'endColumn' => 29,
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
      'mount' => 
      array (
        'name' => 'mount',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 57,
        'endLine' => 83,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'register' => 
      array (
        'name' => 'register',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 85,
        'endLine' => 128,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'form' => 
      array (
        'name' => 'form',
        'parameters' => 
        array (
          'form' => 
          array (
            'name' => 'form',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Filament\\Forms\\Form',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 130,
            'endLine' => 130,
            'startColumn' => 26,
            'endColumn' => 35,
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
            'name' => 'Filament\\Forms\\Form',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 130,
        'endLine' => 167,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'getTitle' => 
      array (
        'name' => 'getTitle',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 169,
        'endLine' => 172,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'getHeading' => 
      array (
        'name' => 'getHeading',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 174,
        'endLine' => 177,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'getSubheading' => 
      array (
        'name' => 'getSubheading',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 179,
        'endLine' => 182,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'hasLogo' => 
      array (
        'name' => 'hasLogo',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 184,
        'endLine' => 187,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'getSlug' => 
      array (
        'name' => 'getSlug',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 189,
        'endLine' => 192,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'prepareVendorPayload' => 
      array (
        'name' => 'prepareVendorPayload',
        'parameters' => 
        array (
          'data' => 
          array (
            'name' => 'data',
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
            'startLine' => 198,
            'endLine' => 198,
            'startColumn' => 45,
            'endColumn' => 55,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param  array<string, mixed>  $data
 * @return array<string, mixed>
 */',
        'startLine' => 198,
        'endLine' => 208,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'identityStep' => 
      array (
        'name' => 'identityStep',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Filament\\Forms\\Components\\Wizard\\Step',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 210,
        'endLine' => 249,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'bankingAndAddressStep' => 
      array (
        'name' => 'bankingAndAddressStep',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Filament\\Forms\\Components\\Wizard\\Step',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 251,
        'endLine' => 316,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'legalDocumentStep' => 
      array (
        'name' => 'legalDocumentStep',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Filament\\Forms\\Components\\Wizard\\Step',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 318,
        'endLine' => 448,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'transporterStep' => 
      array (
        'name' => 'transporterStep',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Filament\\Forms\\Components\\Wizard\\Step',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 450,
        'endLine' => 589,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'picStep' => 
      array (
        'name' => 'picStep',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Filament\\Forms\\Components\\Wizard\\Step',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 591,
        'endLine' => 607,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'picRepeater' => 
      array (
        'name' => 'picRepeater',
        'parameters' => 
        array (
          'statePath' => 
          array (
            'name' => 'statePath',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 609,
            'endLine' => 609,
            'startColumn' => 34,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'label' => 
          array (
            'name' => 'label',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 609,
            'endLine' => 609,
            'startColumn' => 53,
            'endColumn' => 65,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'addActionLabel' => 
          array (
            'name' => 'addActionLabel',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 609,
            'endLine' => 609,
            'startColumn' => 68,
            'endColumn' => 89,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Filament\\Forms\\Components\\Repeater',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 609,
        'endLine' => 644,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'emptyPicRow' => 
      array (
        'name' => 'emptyPicRow',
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
 * @return array{name: null, role: null, phone: null, email: null}
 */',
        'startLine' => 649,
        'endLine' => 657,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'bankNameOptions' => 
      array (
        'name' => 'bankNameOptions',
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
 * @return array<string, string>
 */',
        'startLine' => 662,
        'endLine' => 672,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'serviceTypeOptions' => 
      array (
        'name' => 'serviceTypeOptions',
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
 * @return array<string, string>
 */',
        'startLine' => 677,
        'endLine' => 686,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'supportCustomerOptions' => 
      array (
        'name' => 'supportCustomerOptions',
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
 * @return array<string, string>
 */',
        'startLine' => 691,
        'endLine' => 700,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'workAreaOptions' => 
      array (
        'name' => 'workAreaOptions',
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
 * @return array<string, string>
 */',
        'startLine' => 705,
        'endLine' => 714,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'aliasName' => NULL,
      ),
      'monitoringMethodOptions' => 
      array (
        'name' => 'monitoringMethodOptions',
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
 * @return array<string, string>
 */',
        'startLine' => 719,
        'endLine' => 727,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Filament\\Public\\Pages',
        'declaringClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'implementingClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
        'currentClassName' => 'App\\Filament\\Public\\Pages\\VendorRegistrationPage',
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