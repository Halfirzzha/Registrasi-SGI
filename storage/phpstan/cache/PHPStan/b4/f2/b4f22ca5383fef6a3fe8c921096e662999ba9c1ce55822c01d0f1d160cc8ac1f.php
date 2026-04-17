<?php declare(strict_types = 1);

// odsl-/Users/halfirzzha/Documents/VStudio/Local-Code/Master/PortalPro-SGI/app/Filament/Pages/Auth/Login.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Filament\Pages\Auth\Login
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.1-b25a889a46231bc71bc0ea172602767c4c392624be885cbb20fc3af611de8b3a',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Filament\\Pages\\Auth\\Login',
        'filename' => '/Users/halfirzzha/Documents/VStudio/Local-Code/Master/PortalPro-SGI/app/Filament/Pages/Auth/Login.php',
      ),
    ),
    'namespace' => 'App\\Filament\\Pages\\Auth',
    'name' => 'App\\Filament\\Pages\\Auth\\Login',
    'shortName' => 'Login',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Enterprise-grade custom login page for PortalPro-SGI backoffice.
 *
 * Security features:
 *  - Consent-gated device fingerprinting (geolocation, hardware, network, display)
 *  - Geolocation coordinates encrypted at-rest via Crypt::encryptString (APP_KEY)
 *  - Batched client metadata: 1 sync round-trip + 2 async (geo, battery)
 *  - Full activity log: actor identity + session context + server + client device
 *  - Credential masking in all non-success audit entries
 *  - Alpine.js: zero console.*, zero window.* assignments, block-scoped only
 *  - Octane / FrankenPHP safe: no static state, instance-scoped properties only
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 39,
    'endLine' => 701,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Filament\\Pages\\Auth\\Login',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'CONSENT_VERSION' => 
      array (
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'name' => 'CONSENT_VERSION',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'value' => 
        array (
          'code' => '\'2.0\'',
          'attributes' => 
          array (
            'startLine' => 47,
            'endLine' => 47,
            'startTokenPos' => 146,
            'startFilePos' => 1931,
            'endTokenPos' => 146,
            'endFilePos' => 1935,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 47,
        'endLine' => 47,
        'startColumn' => 5,
        'endColumn' => 49,
      ),
      'CONSENT_TEXT' => 
      array (
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'name' => 'CONSENT_TEXT',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'value' => 
        array (
          'code' => '\'Saya menyetujui kebijakan akses sistem, pemantauan keamanan, dan audit \' . \'aktivitas login — termasuk pengumpulan data perangkat, lokasi, jaringan, \' . \'dan informasi teknis lainnya — untuk mendapatkan akses backoffice SGI.\'',
          'attributes' => 
          array (
            'startLine' => 50,
            'endLine' => 52,
            'startTokenPos' => 159,
            'startFilePos' => 1987,
            'endTokenPos' => 167,
            'endFilePos' => 2232,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 49,
        'endLine' => 52,
        'startColumn' => 5,
        'endColumn' => 85,
      ),
    ),
    'immediateProperties' => 
    array (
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
        'startLine' => 56,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'aliasName' => NULL,
      ),
      'authenticate' => 
      array (
        'name' => 'authenticate',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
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
                  'name' => 'Filament\\Http\\Responses\\Auth\\Contracts\\LoginResponse',
                  'isIdentifier' => false,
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
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 65,
        'endLine' => 101,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'aliasName' => NULL,
      ),
      'getForms' => 
      array (
        'name' => 'getForms',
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
 * @return array<int|string, string|Form>
 */',
        'startLine' => 110,
        'endLine' => 149,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'aliasName' => NULL,
      ),
      'getEmailFormComponent' => 
      array (
        'name' => 'getEmailFormComponent',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Filament\\Forms\\Components\\Component',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 155,
        'endLine' => 165,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'aliasName' => NULL,
      ),
      'getPasswordFormComponent' => 
      array (
        'name' => 'getPasswordFormComponent',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Filament\\Forms\\Components\\Component',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 167,
        'endLine' => 184,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'aliasName' => NULL,
      ),
      'getRememberFormComponent' => 
      array (
        'name' => 'getRememberFormComponent',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Filament\\Forms\\Components\\Component',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 186,
        'endLine' => 189,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'aliasName' => NULL,
      ),
      'getAccessConsentFormComponent' => 
      array (
        'name' => 'getAccessConsentFormComponent',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Filament\\Forms\\Components\\Component',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 191,
        'endLine' => 361,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'aliasName' => NULL,
      ),
      'getCredentialsFromFormData' => 
      array (
        'name' => 'getCredentialsFromFormData',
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
            'startLine' => 371,
            'endLine' => 371,
            'startColumn' => 51,
            'endColumn' => 61,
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
        'startLine' => 371,
        'endLine' => 381,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'aliasName' => NULL,
      ),
      'throwFailureValidationException' => 
      array (
        'name' => 'throwFailureValidationException',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'never',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 383,
        'endLine' => 388,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => true,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'aliasName' => NULL,
      ),
      'logSuccessfulLogin' => 
      array (
        'name' => 'logSuccessfulLogin',
        'parameters' => 
        array (
          'user' => 
          array (
            'name' => 'user',
            'default' => NULL,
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
                      'name' => 'Illuminate\\Contracts\\Auth\\Authenticatable',
                      'isIdentifier' => false,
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
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 408,
            'endLine' => 408,
            'startColumn' => 43,
            'endColumn' => 64,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 408,
            'endLine' => 408,
            'startColumn' => 67,
            'endColumn' => 77,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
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
        'docComment' => '/**
 * Build a complete, structured activity log entry for a successful login.
 *
 * Structure:
 *   actor   → who logged in (id, name, email, role, panel)
 *   session → session ID + consent record
 *   device  → server-side fingerprint + client-side fingerprint
 *
 * Geolocation coordinates (lat/lng) are encrypted via Crypt::encryptString
 * using the application\'s APP_KEY before touching the DB. They cannot be
 * read without the key, protecting user privacy at rest.
 *
 * @param  array<string, mixed>  $data
 */',
        'startLine' => 408,
        'endLine' => 463,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'aliasName' => NULL,
      ),
      'buildClientMetadata' => 
      array (
        'name' => 'buildClientMetadata',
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
            'startLine' => 472,
            'endLine' => 472,
            'startColumn' => 42,
            'endColumn' => 52,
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
 * Parse, validate, and structure all client-side metadata sent from Alpine.js.
 * Encrypts geolocation coordinates before returning (lat/lng never stored plain).
 *
 * @param  array<string, mixed>  $data
 * @return array<string, mixed>
 */',
        'startLine' => 472,
        'endLine' => 549,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'aliasName' => NULL,
      ),
      'ensureAccountIsAllowed' => 
      array (
        'name' => 'ensureAccountIsAllowed',
        'parameters' => 
        array (
          'user' => 
          array (
            'name' => 'user',
            'default' => NULL,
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
                      'name' => 'Illuminate\\Contracts\\Auth\\Authenticatable',
                      'isIdentifier' => false,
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
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 558,
            'endLine' => 558,
            'startColumn' => 47,
            'endColumn' => 68,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 558,
            'endLine' => 558,
            'startColumn' => 71,
            'endColumn' => 81,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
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
        'docComment' => '/**
 * @param  array<string, mixed>  $data
 */',
        'startLine' => 558,
        'endLine' => 627,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => true,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'aliasName' => NULL,
      ),
      'maskCredential' => 
      array (
        'name' => 'maskCredential',
        'parameters' => 
        array (
          'value' => 
          array (
            'name' => 'value',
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
            'startLine' => 641,
            'endLine' => 641,
            'startColumn' => 44,
            'endColumn' => 56,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Mask an email or username for safe inclusion in logs.
 *
 * Examples:
 *   john.doe@example.com → j*******e@example.com
 *   johndoe              → j*****e
 *   ab                   → **
 */',
        'startLine' => 641,
        'endLine' => 666,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 20,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'aliasName' => NULL,
      ),
      'getUserRole' => 
      array (
        'name' => 'getUserRole',
        'parameters' => 
        array (
          'user' => 
          array (
            'name' => 'user',
            'default' => NULL,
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
                      'name' => 'Illuminate\\Contracts\\Auth\\Authenticatable',
                      'isIdentifier' => false,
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
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 674,
            'endLine' => 674,
            'startColumn' => 41,
            'endColumn' => 62,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Duck-typed role resolver. Supports:
 *   - Spatie Laravel Permission (getRoleNames)
 *   - Simple string $user->role attribute
 *   - Fallback to \'staff\'
 */',
        'startLine' => 674,
        'endLine' => 693,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 20,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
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
                  'name' => 'Illuminate\\Contracts\\Support\\Htmlable',
                  'isIdentifier' => false,
                ),
              ),
            ),
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 697,
        'endLine' => 700,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Filament\\Pages\\Auth',
        'declaringClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'implementingClassName' => 'App\\Filament\\Pages\\Auth\\Login',
        'currentClassName' => 'App\\Filament\\Pages\\Auth\\Login',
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