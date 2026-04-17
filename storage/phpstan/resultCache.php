<?php declare(strict_types = 1);

return [
	'lastFullAnalysisTime' => 1776335179,
	'meta' => array (
  'cacheVersion' => 'v12-linesToIgnore',
  'phpstanVersion' => '2.1.47',
  'fnsr' => false,
  'metaExtensions' => 
  array (
  ),
  'phpVersion' => 80420,
  'projectConfig' => '{conditionalTags: {Larastan\\Larastan\\Rules\\NoEnvCallsOutsideOfConfigRule: {phpstan.rules.rule: %noEnvCallsOutsideOfConfig%}, Larastan\\Larastan\\Rules\\NoModelMakeRule: {phpstan.rules.rule: %noModelMake%}, Larastan\\Larastan\\Rules\\NoUnnecessaryCollectionCallRule: {phpstan.rules.rule: %noUnnecessaryCollectionCall%}, Larastan\\Larastan\\Rules\\NoUnnecessaryEnumerableToArrayCallsRule: {phpstan.rules.rule: %noUnnecessaryEnumerableToArrayCalls%}, Larastan\\Larastan\\Rules\\OctaneCompatibilityRule: {phpstan.rules.rule: %checkOctaneCompatibility%}, Larastan\\Larastan\\Rules\\UnusedViewsRule: {phpstan.rules.rule: %checkUnusedViews%}, Larastan\\Larastan\\Rules\\NoMissingTranslationsRule: {phpstan.rules.rule: %checkMissingTranslations%}, Larastan\\Larastan\\Rules\\ModelAppendsRule: {phpstan.rules.rule: %checkModelAppends%}, Larastan\\Larastan\\Rules\\NoPublicModelScopeAndAccessorRule: {phpstan.rules.rule: %checkModelMethodVisibility%}, Larastan\\Larastan\\Rules\\NoAuthFacadeInRequestScopeRule: {phpstan.rules.rule: %checkAuthCallsWhenInRequestScope%}, Larastan\\Larastan\\Rules\\NoAuthHelperInRequestScopeRule: {phpstan.rules.rule: %checkAuthCallsWhenInRequestScope%}, Larastan\\Larastan\\ReturnTypes\\Helpers\\EnvFunctionDynamicFunctionReturnTypeExtension: {phpstan.broker.dynamicFunctionReturnTypeExtension: %generalizeEnvReturnType%}, Larastan\\Larastan\\ReturnTypes\\Helpers\\ConfigFunctionDynamicFunctionReturnTypeExtension: {phpstan.broker.dynamicFunctionReturnTypeExtension: %checkConfigTypes%}, Larastan\\Larastan\\ReturnTypes\\ConfigRepositoryDynamicMethodReturnTypeExtension: {phpstan.broker.dynamicMethodReturnTypeExtension: %checkConfigTypes%}, Larastan\\Larastan\\ReturnTypes\\ConfigFacadeCollectionDynamicStaticMethodReturnTypeExtension: {phpstan.broker.dynamicStaticMethodReturnTypeExtension: %checkConfigTypes%}, Larastan\\Larastan\\Rules\\ConfigCollectionRule: {phpstan.rules.rule: %checkConfigTypes%}}, parameters: {universalObjectCratesClasses: [Illuminate\\Http\\Request, Illuminate\\Support\\Optional], earlyTerminatingFunctionCalls: [abort, dd], mixinExcludeClasses: [Eloquent], bootstrapFiles: [bootstrap.php], checkOctaneCompatibility: false, noEnvCallsOutsideOfConfig: true, noModelMake: true, noUnnecessaryCollectionCall: true, noUnnecessaryCollectionCallOnly: [], noUnnecessaryCollectionCallExcept: [], noUnnecessaryEnumerableToArrayCalls: false, squashedMigrationsPath: [], databaseMigrationsPath: [], disableMigrationScan: false, disableSchemaScan: false, configDirectories: [], viewDirectories: [], translationDirectories: [], checkModelProperties: true, checkUnusedViews: false, checkMissingTranslations: false, checkModelAppends: true, checkModelMethodVisibility: false, generalizeEnvReturnType: false, checkConfigTypes: false, checkAuthCallsWhenInRequestScope: false, parseModelCastsMethod: false, enableMigrationCache: false, level: 6, paths: [/app/app, /app/routes, /app/config], tmpDir: /app/storage/phpstan, treatPhpDocTypesAsCertain: false}, rules: [Larastan\\Larastan\\Rules\\UselessConstructs\\NoUselessWithFunctionCallsRule, Larastan\\Larastan\\Rules\\UselessConstructs\\NoUselessValueFunctionCallsRule, Larastan\\Larastan\\Rules\\DeferrableServiceProviderMissingProvidesRule, Larastan\\Larastan\\Rules\\ConsoleCommand\\UndefinedArgumentOrOptionRule], services: {{class: Larastan\\Larastan\\Methods\\RelationForwardsCallsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\ModelForwardsCallsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\EloquentBuilderForwardsCallsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\HigherOrderTapProxyExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\HigherOrderCollectionProxyExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\StorageMethodsClassReflectionExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\ContractsMethodsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\FacadesMethodsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\ManagersMethodsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\AuthsMethodsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\ModelFactoryMethodsClassReflectionExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\RedirectResponseMethodsClassReflectionExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\MacroMethodsClassReflectionExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\ViewWithMethodsClassReflectionExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Properties\\ModelAccessorExtension, tags: [phpstan.broker.propertiesClassReflectionExtension]}, {class: Larastan\\Larastan\\Properties\\ModelPropertyExtension, tags: [phpstan.broker.propertiesClassReflectionExtension]}, {class: Larastan\\Larastan\\Properties\\HigherOrderCollectionProxyPropertyExtension, tags: [phpstan.broker.propertiesClassReflectionExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\HigherOrderTapProxyExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ContainerArrayAccessDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension], arguments: {className: Illuminate\\Contracts\\Container\\Container}}, {class: Larastan\\Larastan\\ReturnTypes\\ContainerArrayAccessDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension], arguments: {className: Illuminate\\Container\\Container}}, {class: Larastan\\Larastan\\ReturnTypes\\ContainerArrayAccessDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension], arguments: {className: Illuminate\\Foundation\\Application}}, {class: Larastan\\Larastan\\ReturnTypes\\ContainerArrayAccessDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension], arguments: {className: Illuminate\\Contracts\\Foundation\\Application}}, {class: Larastan\\Larastan\\Properties\\ModelRelationsExtension, tags: [phpstan.broker.propertiesClassReflectionExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ModelOnlyDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ModelFactoryDynamicStaticMethodReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ModelDynamicStaticMethodReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\AppMakeDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\AuthExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\GuardDynamicStaticMethodReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\AuthManagerExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\DateExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\GuardExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\RequestFileExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\RequestRouteExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\RequestUserExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\EloquentBuilderExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\RelationCollectionExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\TestCaseExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\Support\\CollectionHelper}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\AuthExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\CollectExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\NowAndTodayExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\ResponseExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\ValidatorExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\LiteralExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\CollectionFilterRejectDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\CollectionWhereNotNullDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\NewModelQueryDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\FactoryDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\Types\\AbortIfFunctionTypeSpecifyingExtension, tags: [phpstan.typeSpecifier.functionTypeSpecifyingExtension], arguments: {methodName: abort, negate: false}}, {class: Larastan\\Larastan\\Types\\AbortIfFunctionTypeSpecifyingExtension, tags: [phpstan.typeSpecifier.functionTypeSpecifyingExtension], arguments: {methodName: abort, negate: true}}, {class: Larastan\\Larastan\\Types\\AbortIfFunctionTypeSpecifyingExtension, tags: [phpstan.typeSpecifier.functionTypeSpecifyingExtension], arguments: {methodName: throw, negate: false}}, {class: Larastan\\Larastan\\Types\\AbortIfFunctionTypeSpecifyingExtension, tags: [phpstan.typeSpecifier.functionTypeSpecifyingExtension], arguments: {methodName: throw, negate: true}}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\AppExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\ValueExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\StrExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\TapExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\StorageDynamicStaticMethodReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\Types\\GenericEloquentCollectionTypeNodeResolverExtension, tags: [phpstan.phpDoc.typeNodeResolverExtension]}, {class: Larastan\\Larastan\\Types\\ViewStringTypeNodeResolverExtension, tags: [phpstan.phpDoc.typeNodeResolverExtension]}, {class: Larastan\\Larastan\\Rules\\OctaneCompatibilityRule}, {class: Larastan\\Larastan\\Rules\\NoEnvCallsOutsideOfConfigRule, arguments: {configDirectories: %configDirectories%}}, {class: Larastan\\Larastan\\Rules\\NoModelMakeRule}, {class: Larastan\\Larastan\\Rules\\NoUnnecessaryCollectionCallRule, arguments: {onlyMethods: %noUnnecessaryCollectionCallOnly%, excludeMethods: %noUnnecessaryCollectionCallExcept%}}, {class: Larastan\\Larastan\\Rules\\NoUnnecessaryEnumerableToArrayCallsRule}, {class: Larastan\\Larastan\\Rules\\ModelAppendsRule}, {class: Larastan\\Larastan\\Rules\\NoPublicModelScopeAndAccessorRule}, {class: Larastan\\Larastan\\Types\\GenericEloquentBuilderTypeNodeResolverExtension, tags: [phpstan.phpDoc.typeNodeResolverExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\AppEnvironmentReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension], arguments: {class: Illuminate\\Foundation\\Application}}, {class: Larastan\\Larastan\\ReturnTypes\\AppEnvironmentReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension], arguments: {class: Illuminate\\Contracts\\Foundation\\Application}}, {class: Larastan\\Larastan\\ReturnTypes\\AppFacadeEnvironmentReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\Types\\ModelProperty\\ModelPropertyTypeNodeResolverExtension, tags: [phpstan.phpDoc.typeNodeResolverExtension], arguments: {active: %checkModelProperties%}}, {class: Larastan\\Larastan\\Types\\CollectionOf\\CollectionOfTypeNodeResolverExtension, tags: [phpstan.phpDoc.typeNodeResolverExtension]}, {class: Larastan\\Larastan\\Properties\\MigrationHelper, arguments: {databaseMigrationPath: %databaseMigrationsPath%, disableMigrationScan: %disableMigrationScan%, parser: @migrationsParser, reflectionProvider: @reflectionProvider}}, iamcalSqlParser: {class: Larastan\\Larastan\\SQL\\IamcalSqlParser, autowired: false}, sqlParserFactory: {class: Larastan\\Larastan\\SQL\\SqlParserFactory, arguments: {iamcalSqlParser: @iamcalSqlParser}}, sqlParser: {type: Larastan\\Larastan\\SQL\\SqlParser, factory: [@sqlParserFactory, create]}, {class: Larastan\\Larastan\\Properties\\SquashedMigrationHelper, arguments: {schemaPaths: %squashedMigrationsPath%, disableSchemaScan: %disableSchemaScan%}}, {class: Larastan\\Larastan\\Properties\\ModelCastHelper, arguments: {parser: @currentPhpVersionSimpleDirectParser, parseModelCastsMethod: %parseModelCastsMethod%}}, {class: Larastan\\Larastan\\Properties\\MigrationCache, arguments: {cacheDirectory: %tmpDir%, enabled: %enableMigrationCache%}}, {class: Larastan\\Larastan\\Properties\\ModelPropertyHelper}, {class: Larastan\\Larastan\\Rules\\ModelRuleHelper}, {class: Larastan\\Larastan\\Methods\\BuilderHelper, arguments: {checkProperties: %checkModelProperties%}}, {class: Larastan\\Larastan\\Rules\\RelationExistenceRule, tags: [phpstan.rules.rule]}, {class: Larastan\\Larastan\\Rules\\CheckDispatchArgumentTypesCompatibleWithClassConstructorRule, arguments: {dispatchableClass: Illuminate\\Foundation\\Bus\\Dispatchable}, tags: [phpstan.rules.rule]}, {class: Larastan\\Larastan\\Rules\\CheckDispatchArgumentTypesCompatibleWithClassConstructorRule, arguments: {dispatchableClass: Illuminate\\Foundation\\Events\\Dispatchable}, tags: [phpstan.rules.rule]}, {class: Larastan\\Larastan\\Properties\\Schema\\MySqlDataTypeToPhpTypeConverter}, {class: Larastan\\Larastan\\LarastanStubFilesExtension, tags: [phpstan.stubFilesExtension]}, {class: Larastan\\Larastan\\Rules\\UnusedViewsRule}, {class: Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedEmailViewCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedViewMakeCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedViewFacadeMakeCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedRouteFacadeViewCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedViewInAnotherViewCollector}, {class: Larastan\\Larastan\\Support\\ViewFileHelper, arguments: {viewDirectories: %viewDirectories%}}, {class: Larastan\\Larastan\\Support\\ViewParser, arguments: {parser: @currentPhpVersionSimpleDirectParser}}, {class: Larastan\\Larastan\\Rules\\NoMissingTranslationsRule, arguments: {translationDirectories: %translationDirectories%}}, {class: Larastan\\Larastan\\Collectors\\UsedTranslationFunctionCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedTranslationTranslatorCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedTranslationFacadeCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedTranslationViewCollector}, {class: Larastan\\Larastan\\ReturnTypes\\ApplicationMakeDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ContainerMakeDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ConsoleCommand\\ArgumentDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ConsoleCommand\\HasArgumentDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ConsoleCommand\\OptionDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ConsoleCommand\\HasOptionDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\TranslatorGetReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\LangGetReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\TransHelperReturnTypeExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\DoubleUnderscoreHelperReturnTypeExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\AppMakeHelper}, {class: Larastan\\Larastan\\Internal\\ConsoleApplicationResolver}, {class: Larastan\\Larastan\\Internal\\ConsoleApplicationHelper}, {class: Larastan\\Larastan\\Support\\HigherOrderCollectionProxyHelper}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\ConfigFunctionDynamicFunctionReturnTypeExtension}, {class: Larastan\\Larastan\\ReturnTypes\\ConfigRepositoryDynamicMethodReturnTypeExtension}, {class: Larastan\\Larastan\\ReturnTypes\\ConfigFacadeCollectionDynamicStaticMethodReturnTypeExtension}, {class: Larastan\\Larastan\\Support\\ConfigParser, arguments: {parser: @currentPhpVersionSimpleDirectParser, configPaths: %configDirectories%, treatPhpDocTypesAsCertain: %treatPhpDocTypesAsCertain%}}, {class: Larastan\\Larastan\\Internal\\ConfigHelper}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\EnvFunctionDynamicFunctionReturnTypeExtension}, {class: Larastan\\Larastan\\ReturnTypes\\FormRequestSafeDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\EloquentCollectionMapDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\Rules\\NoAuthFacadeInRequestScopeRule}, {class: Larastan\\Larastan\\Rules\\NoAuthHelperInRequestScopeRule}, {class: Larastan\\Larastan\\Rules\\ConfigCollectionRule}, {class: Illuminate\\Filesystem\\Filesystem, autowired: self}, migrationsParser: {class: PHPStan\\Parser\\CachedParser, arguments: {originalParser: @currentPhpVersionSimpleDirectParser, cachedNodesByStringCountMax: %cache.nodesByStringCountMax%}, autowired: false}}}',
  'analysedPaths' => 
  array (
    0 => '/app/app',
    1 => '/app/routes',
    2 => '/app/config',
  ),
  'scannedFiles' => 
  array (
  ),
  'composerLocks' => 
  array (
    '/app/composer.lock' => 'adf06879400f4285cc8fad5be0b6e7f77e955435b70c9bd8e6f4802d41068a0f',
  ),
  'composerInstalled' => 
  array (
    '/app/vendor/composer/installed.php' => 
    array (
      'versions' => 
      array (
        'alperenersoy/filament-export' => 
        array (
          'pretty_version' => 'v3.0.13',
          'version' => '3.0.13.0',
          'reference' => '550cce9debfefa4a497730eadae53074c602e49f',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../alperenersoy/filament-export',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'anourvalar/eloquent-serialize' => 
        array (
          'pretty_version' => '1.3.7',
          'version' => '1.3.7.0',
          'reference' => 'b6b16ab61316fb9885dff1ede29e72441c7098c0',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../anourvalar/eloquent-serialize',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'asmit/filament-upload' => 
        array (
          'pretty_version' => 'v2.0.0',
          'version' => '2.0.0.0',
          'reference' => 'eb7ad5a394820a999dcb2b53fdf9176776e7843c',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../asmit/filament-upload',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'awcodes/filament-badgeable-column' => 
        array (
          'pretty_version' => 'v2.3.4',
          'version' => '2.3.4.0',
          'reference' => '53e01f6f3431d8673f949d1e0e834f67e09ed17a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../awcodes/filament-badgeable-column',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'awcodes/filament-tiptap-editor' => 
        array (
          'pretty_version' => 'v3.5.16',
          'version' => '3.5.16.0',
          'reference' => 'c655c364f0f6f3436227b54615f21ef10d5971f4',
          'type' => 'package',
          'install_path' => '/app/vendor/composer/../awcodes/filament-tiptap-editor',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'barryvdh/laravel-dompdf' => 
        array (
          'pretty_version' => 'v3.1.2',
          'version' => '3.1.2.0',
          'reference' => 'ee3b72b19ccdf57d0243116ecb2b90261344dedc',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../barryvdh/laravel-dompdf',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'blade-ui-kit/blade-heroicons' => 
        array (
          'pretty_version' => '2.7.0',
          'version' => '2.7.0.0',
          'reference' => '66fa8ba09dba12e0cdb410b8cb94f3b890eca440',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../blade-ui-kit/blade-heroicons',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'blade-ui-kit/blade-icons' => 
        array (
          'pretty_version' => '1.9.1',
          'version' => '1.9.1.0',
          'reference' => '377eede719f9690b03bbbfd516afef887e27634a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../blade-ui-kit/blade-icons',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'brianium/paratest' => 
        array (
          'pretty_version' => 'v7.20.0',
          'version' => '7.20.0.0',
          'reference' => '81c80677c9ec0ed4ef16b246167f11dec81a6e3d',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../brianium/paratest',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'brick/math' => 
        array (
          'pretty_version' => '0.14.8',
          'version' => '0.14.8.0',
          'reference' => '63422359a44b7f06cae63c3b429b59e8efcc0629',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../brick/math',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'carbonphp/carbon-doctrine-types' => 
        array (
          'pretty_version' => '3.2.0',
          'version' => '3.2.0.0',
          'reference' => '18ba5ddfec8976260ead6e866180bd5d2f71aa1d',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../carbonphp/carbon-doctrine-types',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'clue/redis-protocol' => 
        array (
          'pretty_version' => 'v0.3.2',
          'version' => '0.3.2.0',
          'reference' => '6f565332f5531b7722d1e9c445314b91862f6d6c',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../clue/redis-protocol',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'clue/redis-react' => 
        array (
          'pretty_version' => 'v2.8.0',
          'version' => '2.8.0.0',
          'reference' => '84569198dfd5564977d2ae6a32de4beb5a24bdca',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../clue/redis-react',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'composer/semver' => 
        array (
          'pretty_version' => '3.4.4',
          'version' => '3.4.4.0',
          'reference' => '198166618906cb2de69b95d7d47e5fa8aa1b2b95',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/./semver',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'cordoval/hamcrest-php' => 
        array (
          'dev_requirement' => true,
          'replaced' => 
          array (
            0 => '*',
          ),
        ),
        'danharrin/date-format-converter' => 
        array (
          'pretty_version' => 'v0.3.1',
          'version' => '0.3.1.0',
          'reference' => '7c31171bc981e48726729a5f3a05a2d2b63f0b1e',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../danharrin/date-format-converter',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'danharrin/livewire-rate-limiting' => 
        array (
          'pretty_version' => 'v2.2.0',
          'version' => '2.2.0.0',
          'reference' => 'c03e649220089f6e5a52d422e24e3f98c73e456d',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../danharrin/livewire-rate-limiting',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'danihidayatx/image-optimizer' => 
        array (
          'pretty_version' => 'v2.1.2',
          'version' => '2.1.2.0',
          'reference' => 'cb0f9c761842351992bc9aeb45750c61b4b49207',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../danihidayatx/image-optimizer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'davedevelopment/hamcrest-php' => 
        array (
          'dev_requirement' => true,
          'replaced' => 
          array (
            0 => '*',
          ),
        ),
        'dflydev/dot-access-data' => 
        array (
          'pretty_version' => 'v3.0.3',
          'version' => '3.0.3.0',
          'reference' => 'a23a2bf4f31d3518f3ecb38660c95715dfead60f',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../dflydev/dot-access-data',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'doctrine/dbal' => 
        array (
          'pretty_version' => '4.4.3',
          'version' => '4.4.3.0',
          'reference' => '61e730f1658814821a85f2402c945f3883407dec',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../doctrine/dbal',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'doctrine/deprecations' => 
        array (
          'pretty_version' => '1.1.6',
          'version' => '1.1.6.0',
          'reference' => 'd4fe3e6fd9bb9e72557a19674f44d8ac7db4c6ca',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../doctrine/deprecations',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'doctrine/inflector' => 
        array (
          'pretty_version' => '2.1.0',
          'version' => '2.1.0.0',
          'reference' => '6d6c96277ea252fc1304627204c3d5e6e15faa3b',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../doctrine/inflector',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'doctrine/lexer' => 
        array (
          'pretty_version' => '3.0.1',
          'version' => '3.0.1.0',
          'reference' => '31ad66abc0fc9e1a1f2d9bc6a42668d2fbbcd6dd',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../doctrine/lexer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'dompdf/dompdf' => 
        array (
          'pretty_version' => 'v3.1.5',
          'version' => '3.1.5.0',
          'reference' => 'f11ead23a8a76d0ff9bbc6c7c8fd7e05ca328496',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../dompdf/dompdf',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'dompdf/php-font-lib' => 
        array (
          'pretty_version' => '1.0.2',
          'version' => '1.0.2.0',
          'reference' => 'a6e9a688a2a80016ac080b97be73d3e10c444c9a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../dompdf/php-font-lib',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'dompdf/php-svg-lib' => 
        array (
          'pretty_version' => '1.0.2',
          'version' => '1.0.2.0',
          'reference' => '8259ffb930817e72b1ff1caef5d226501f3dfeb1',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../dompdf/php-svg-lib',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'dragonmantank/cron-expression' => 
        array (
          'pretty_version' => 'v3.6.0',
          'version' => '3.6.0.0',
          'reference' => 'd61a8a9604ec1f8c3d150d09db6ce98b32675013',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../dragonmantank/cron-expression',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'egulias/email-validator' => 
        array (
          'pretty_version' => '4.0.4',
          'version' => '4.0.4.0',
          'reference' => 'd42c8731f0624ad6bdc8d3e5e9a4524f68801cfa',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../egulias/email-validator',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'evenement/evenement' => 
        array (
          'pretty_version' => 'v3.0.2',
          'version' => '3.0.2.0',
          'reference' => '0a16b0d71ab13284339abb99d9d2bd813640efbc',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../evenement/evenement',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'fakerphp/faker' => 
        array (
          'pretty_version' => 'v1.24.1',
          'version' => '1.24.1.0',
          'reference' => 'e0ee18eb1e6dc3cda3ce9fd97e5a0689a88a64b5',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../fakerphp/faker',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'fidry/cpu-core-counter' => 
        array (
          'pretty_version' => '1.3.0',
          'version' => '1.3.0.0',
          'reference' => 'db9508f7b1474469d9d3c53b86f817e344732678',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../fidry/cpu-core-counter',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'filament/actions' => 
        array (
          'pretty_version' => 'v3.3.50',
          'version' => '3.3.50.0',
          'reference' => '3cb3e1f9094ed3b4bc102616966c365138c908bc',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../filament/actions',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'filament/filament' => 
        array (
          'pretty_version' => 'v3.3.50',
          'version' => '3.3.50.0',
          'reference' => 'a7db5758d7693f589412ec4a768f13077960f1e8',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../filament/filament',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'filament/forms' => 
        array (
          'pretty_version' => 'v3.3.50',
          'version' => '3.3.50.0',
          'reference' => '427473802e2e34c1b8be7c1a32b02a951f7fe152',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../filament/forms',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'filament/infolists' => 
        array (
          'pretty_version' => 'v3.3.50',
          'version' => '3.3.50.0',
          'reference' => '9cef7bf9f46756a8adf762ced62952e8c239b840',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../filament/infolists',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'filament/notifications' => 
        array (
          'pretty_version' => 'v3.3.50',
          'version' => '3.3.50.0',
          'reference' => '3a6ef54b6a8cefc79858e7033e4d6b65fb2d859b',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../filament/notifications',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'filament/spatie-laravel-media-library-plugin' => 
        array (
          'pretty_version' => 'v3.3.50',
          'version' => '3.3.50.0',
          'reference' => 'd244fe7031f0cab35576e34352ff6edd5e3fcb9f',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../filament/spatie-laravel-media-library-plugin',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'filament/support' => 
        array (
          'pretty_version' => 'v3.3.50',
          'version' => '3.3.50.0',
          'reference' => '493bd79d4f4ae7b9256c317af742354318a6f4e0',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../filament/support',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'filament/tables' => 
        array (
          'pretty_version' => 'v3.3.50',
          'version' => '3.3.50.0',
          'reference' => 'fb0ab986950dc8129725f676bdb310851b18403f',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../filament/tables',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'filament/widgets' => 
        array (
          'pretty_version' => 'v3.3.50',
          'version' => '3.3.50.0',
          'reference' => 'f58ff26e81ca2557205e3111e1d9d05c258cc206',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../filament/widgets',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'filp/whoops' => 
        array (
          'pretty_version' => '2.18.4',
          'version' => '2.18.4.0',
          'reference' => 'd2102955e48b9fd9ab24280a7ad12ed552752c4d',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../filp/whoops',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'fruitcake/php-cors' => 
        array (
          'pretty_version' => 'v1.4.0',
          'version' => '1.4.0.0',
          'reference' => '38aaa6c3fd4c157ffe2a4d10aa8b9b16ba8de379',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../fruitcake/php-cors',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'graham-campbell/result-type' => 
        array (
          'pretty_version' => 'v1.1.4',
          'version' => '1.1.4.0',
          'reference' => 'e01f4a821471308ba86aa202fed6698b6b695e3b',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../graham-campbell/result-type',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'guzzlehttp/guzzle' => 
        array (
          'pretty_version' => '7.10.0',
          'version' => '7.10.0.0',
          'reference' => 'b51ac707cfa420b7bfd4e4d5e510ba8008e822b4',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../guzzlehttp/guzzle',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'guzzlehttp/promises' => 
        array (
          'pretty_version' => '2.3.0',
          'version' => '2.3.0.0',
          'reference' => '481557b130ef3790cf82b713667b43030dc9c957',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../guzzlehttp/promises',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'guzzlehttp/psr7' => 
        array (
          'pretty_version' => '2.9.0',
          'version' => '2.9.0.0',
          'reference' => '7d0ed42f28e42d61352a7a79de682e5e67fec884',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../guzzlehttp/psr7',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'guzzlehttp/uri-template' => 
        array (
          'pretty_version' => 'v1.0.5',
          'version' => '1.0.5.0',
          'reference' => '4f4bbd4e7172148801e76e3decc1e559bdee34e1',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../guzzlehttp/uri-template',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'hamcrest/hamcrest-php' => 
        array (
          'pretty_version' => 'v2.1.1',
          'version' => '2.1.1.0',
          'reference' => 'f8b1c0173b22fa6ec77a81fe63e5b01eba7e6487',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../hamcrest/hamcrest-php',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'hugomyb/filament-media-action' => 
        array (
          'pretty_version' => 'v3.1.1.9',
          'version' => '3.1.1.9',
          'reference' => '541b3c9f45c64858438d578c909d43f83b5cdb61',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../hugomyb/filament-media-action',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'iamcal/sql-parser' => 
        array (
          'pretty_version' => 'v0.7',
          'version' => '0.7.0.0',
          'reference' => '610392f38de49a44dab08dc1659960a29874c4b8',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../iamcal/sql-parser',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'illuminate/auth' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/broadcasting' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/bus' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/cache' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/collections' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/concurrency' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/conditionable' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/config' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/console' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/container' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/contracts' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/cookie' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/database' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/encryption' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/events' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/filesystem' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/hashing' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/http' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/json-schema' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/log' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/macroable' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/mail' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/notifications' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/pagination' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/pipeline' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/process' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/queue' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/redis' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/reflection' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/routing' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/session' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/support' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/testing' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/translation' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/validation' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'illuminate/view' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v12.56.0',
          ),
        ),
        'intervention/gif' => 
        array (
          'pretty_version' => '4.2.4',
          'version' => '4.2.4.0',
          'reference' => 'c3598a16ebe7690cd55640c44144a9df383ea73c',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../intervention/gif',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'intervention/image' => 
        array (
          'pretty_version' => '3.11.7',
          'version' => '3.11.7.0',
          'reference' => '2159bcccff18f09d2a392679b81a82c5a003f9bb',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../intervention/image',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'jean85/pretty-package-versions' => 
        array (
          'pretty_version' => '2.1.1',
          'version' => '2.1.1.0',
          'reference' => '4d7aa5dab42e2a76d99559706022885de0e18e1a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../jean85/pretty-package-versions',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'kirschbaum-development/eloquent-power-joins' => 
        array (
          'pretty_version' => '4.3.1',
          'version' => '4.3.1.0',
          'reference' => '3f77b096c1e8b5aa1fc40d7080e55e795f3430ae',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../kirschbaum-development/eloquent-power-joins',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'kodova/hamcrest-php' => 
        array (
          'dev_requirement' => true,
          'replaced' => 
          array (
            0 => '*',
          ),
        ),
        'laminas/laminas-diactoros' => 
        array (
          'pretty_version' => '3.8.0',
          'version' => '3.8.0.0',
          'reference' => '60c182916b2749480895601649563970f3f12ec4',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../laminas/laminas-diactoros',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'larastan/larastan' => 
        array (
          'pretty_version' => 'v3.9.5',
          'version' => '3.9.5.0',
          'reference' => 'aa637ef3c9102490e0fa9a7ea4fbdbbce4471f34',
          'type' => 'phpstan-extension',
          'install_path' => '/app/vendor/composer/../larastan/larastan',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'laravel/framework' => 
        array (
          'pretty_version' => 'v12.56.0',
          'version' => '12.56.0.0',
          'reference' => 'dac16d424b59debb2273910dde88eb7050a2a709',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../laravel/framework',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'laravel/horizon' => 
        array (
          'pretty_version' => 'v5.45.6',
          'version' => '5.45.6.0',
          'reference' => '629707ff3cce9ff72715e7815f74dda10bdcbe0a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../laravel/horizon',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'laravel/octane' => 
        array (
          'pretty_version' => 'v2.17.1',
          'version' => '2.17.1.0',
          'reference' => 'eb6150b9aa30956e3a2c04dfebf3a03c5d963a3a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../laravel/octane',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'laravel/pail' => 
        array (
          'pretty_version' => 'v1.2.6',
          'version' => '1.2.6.0',
          'reference' => 'aa71a01c309e7f66bc2ec4fb1a59291b82eb4abf',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../laravel/pail',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'laravel/pint' => 
        array (
          'pretty_version' => 'v1.29.0',
          'version' => '1.29.0.0',
          'reference' => 'bdec963f53172c5e36330f3a400604c69bf02d39',
          'type' => 'project',
          'install_path' => '/app/vendor/composer/../laravel/pint',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'laravel/prompts' => 
        array (
          'pretty_version' => 'v0.3.16',
          'version' => '0.3.16.0',
          'reference' => '11e7d5f93803a2190b00e145142cb00a33d17ad2',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../laravel/prompts',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'laravel/reverb' => 
        array (
          'pretty_version' => 'v1.10.0',
          'version' => '1.10.0.0',
          'reference' => 'a9c2b24ba455d0b2c22bb2851c15ba1adcb75240',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../laravel/reverb',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'laravel/sentinel' => 
        array (
          'pretty_version' => 'v1.1.0',
          'version' => '1.1.0.0',
          'reference' => '972d9885d9d14312a118e9565c4e6ecc5e751ea1',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../laravel/sentinel',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'laravel/serializable-closure' => 
        array (
          'pretty_version' => 'v2.0.12',
          'version' => '2.0.12.0',
          'reference' => 'a6abb4e54f6fcd3138120b9ad497f0bd146f9919',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../laravel/serializable-closure',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'laravel/tinker' => 
        array (
          'pretty_version' => 'v3.0.2',
          'version' => '3.0.2.0',
          'reference' => '4faba77764bd33411735936acdf30446d058c78b',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../laravel/tinker',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/commonmark' => 
        array (
          'pretty_version' => '2.8.2',
          'version' => '2.8.2.0',
          'reference' => '59fb075d2101740c337c7216e3f32b36c204218b',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../league/commonmark',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/config' => 
        array (
          'pretty_version' => 'v1.2.0',
          'version' => '1.2.0.0',
          'reference' => '754b3604fb2984c71f4af4a9cbe7b57f346ec1f3',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../league/config',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/csv' => 
        array (
          'pretty_version' => '9.28.0',
          'version' => '9.28.0.0',
          'reference' => '6582ace29ae09ba5b07049d40ea13eb19c8b5073',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../league/csv',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/flysystem' => 
        array (
          'pretty_version' => '3.33.0',
          'version' => '3.33.0.0',
          'reference' => '570b8871e0ce693764434b29154c54b434905350',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../league/flysystem',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/flysystem-local' => 
        array (
          'pretty_version' => '3.31.0',
          'version' => '3.31.0.0',
          'reference' => '2f669db18a4c20c755c2bb7d3a7b0b2340488079',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../league/flysystem-local',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/mime-type-detection' => 
        array (
          'pretty_version' => '1.16.0',
          'version' => '1.16.0.0',
          'reference' => '2d6702ff215bf922936ccc1ad31007edc76451b9',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../league/mime-type-detection',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/uri' => 
        array (
          'pretty_version' => '7.8.1',
          'version' => '7.8.1.0',
          'reference' => '08cf38e3924d4f56238125547b5720496fac8fd4',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../league/uri',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/uri-interfaces' => 
        array (
          'pretty_version' => '7.8.1',
          'version' => '7.8.1.0',
          'reference' => '85d5c77c5d6d3af6c54db4a78246364908f3c928',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../league/uri-interfaces',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'livewire/livewire' => 
        array (
          'pretty_version' => 'v3.7.15',
          'version' => '3.7.15.0',
          'reference' => 'd68e65beb7717eaabef74a1cf63cd1670260ff5f',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../livewire/livewire',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'maennchen/zipstream-php' => 
        array (
          'pretty_version' => '3.2.2',
          'version' => '3.2.2.0',
          'reference' => '77bebeb4c6c340bb3c11c843b2cffd8bbfde4d5e',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../maennchen/zipstream-php',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'masterminds/html5' => 
        array (
          'pretty_version' => '2.10.0',
          'version' => '2.10.0.0',
          'reference' => 'fcf91eb64359852f00d921887b219479b4f21251',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../masterminds/html5',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'mockery/mockery' => 
        array (
          'pretty_version' => '1.6.12',
          'version' => '1.6.12.0',
          'reference' => '1f4efdd7d3beafe9807b08156dfcb176d18f1699',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../mockery/mockery',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'monolog/monolog' => 
        array (
          'pretty_version' => '3.10.0',
          'version' => '3.10.0.0',
          'reference' => 'b321dd6749f0bf7189444158a3ce785cc16d69b0',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../monolog/monolog',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'mtdowling/cron-expression' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => '^1.0',
          ),
        ),
        'myclabs/deep-copy' => 
        array (
          'pretty_version' => '1.13.4',
          'version' => '1.13.4.0',
          'reference' => '07d290f0c47959fd5eed98c95ee5602db07e0b6a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../myclabs/deep-copy',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'nesbot/carbon' => 
        array (
          'pretty_version' => '3.11.4',
          'version' => '3.11.4.0',
          'reference' => 'e890471a3494740f7d9326d72ce6a8c559ffee60',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../nesbot/carbon',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'nette/schema' => 
        array (
          'pretty_version' => 'v1.3.5',
          'version' => '1.3.5.0',
          'reference' => 'f0ab1a3cda782dbc5da270d28545236aa80c4002',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../nette/schema',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'nette/utils' => 
        array (
          'pretty_version' => 'v4.1.3',
          'version' => '4.1.3.0',
          'reference' => 'bb3ea637e3d131d72acc033cfc2746ee893349fe',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../nette/utils',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'nikic/php-parser' => 
        array (
          'pretty_version' => 'v5.7.0',
          'version' => '5.7.0.0',
          'reference' => 'dca41cd15c2ac9d055ad70dbfd011130757d1f82',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../nikic/php-parser',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'nunomaduro/collision' => 
        array (
          'pretty_version' => 'v8.9.3',
          'version' => '8.9.3.0',
          'reference' => 'b0d8ab95b29c3189aeeb902d81215231df4c1b64',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../nunomaduro/collision',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'nunomaduro/termwind' => 
        array (
          'pretty_version' => 'v2.4.0',
          'version' => '2.4.0.0',
          'reference' => '712a31b768f5daea284c2169a7d227031001b9a8',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../nunomaduro/termwind',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'openspout/openspout' => 
        array (
          'pretty_version' => 'v4.32.0',
          'version' => '4.32.0.0',
          'reference' => '41f045c1f632e1474e15d4c7bc3abcb4a153563d',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../openspout/openspout',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'paragonie/sodium_compat' => 
        array (
          'pretty_version' => 'v2.5.0',
          'version' => '2.5.0.0',
          'reference' => '4714da6efdc782c06690bc72ce34fae7941c2d9f',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../paragonie/sodium_compat',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'pestphp/pest' => 
        array (
          'pretty_version' => 'v4.6.0',
          'version' => '4.6.0.0',
          'reference' => '4e03cd3edbae9bb9e024660a6380ebb5832a6df9',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../pestphp/pest',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'pestphp/pest-plugin' => 
        array (
          'pretty_version' => 'v4.0.0',
          'version' => '4.0.0.0',
          'reference' => '9d4b93d7f73d3f9c3189bb22c220fef271cdf568',
          'type' => 'composer-plugin',
          'install_path' => '/app/vendor/composer/../pestphp/pest-plugin',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'pestphp/pest-plugin-arch' => 
        array (
          'pretty_version' => 'v4.0.2',
          'version' => '4.0.2.0',
          'reference' => '3fb0d02a91b9da504b139dc7ab2a31efb7c3215c',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../pestphp/pest-plugin-arch',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'pestphp/pest-plugin-laravel' => 
        array (
          'pretty_version' => 'v4.1.0',
          'version' => '4.1.0.0',
          'reference' => '3057a36669ff11416cc0dc2b521b3aec58c488d0',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../pestphp/pest-plugin-laravel',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'pestphp/pest-plugin-mutate' => 
        array (
          'pretty_version' => 'v4.0.1',
          'version' => '4.0.1.0',
          'reference' => 'd9b32b60b2385e1688a68cc227594738ec26d96c',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../pestphp/pest-plugin-mutate',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'pestphp/pest-plugin-profanity' => 
        array (
          'pretty_version' => 'v4.2.1',
          'version' => '4.2.1.0',
          'reference' => '343cfa6f3564b7e35df0ebb77b7fa97039f72b27',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../pestphp/pest-plugin-profanity',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phar-io/manifest' => 
        array (
          'pretty_version' => '2.0.4',
          'version' => '2.0.4.0',
          'reference' => '54750ef60c58e43759730615a392c31c80e23176',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phar-io/manifest',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phar-io/version' => 
        array (
          'pretty_version' => '3.2.1',
          'version' => '3.2.1.0',
          'reference' => '4f7fd7836c6f332bb2933569e566a0d6c4cbed74',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phar-io/version',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpdocumentor/reflection-common' => 
        array (
          'pretty_version' => '2.2.0',
          'version' => '2.2.0.0',
          'reference' => '1d01c49d4ed62f25aa84a747ad35d5a16924662b',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phpdocumentor/reflection-common',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpdocumentor/reflection-docblock' => 
        array (
          'pretty_version' => '6.0.3',
          'version' => '6.0.3.0',
          'reference' => '7bae67520aa9f5ecc506d646810bd40d9da54582',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phpdocumentor/reflection-docblock',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpdocumentor/type-resolver' => 
        array (
          'pretty_version' => '2.0.0',
          'version' => '2.0.0.0',
          'reference' => '327a05bbee54120d4786a0dc67aad30226ad4cf9',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phpdocumentor/type-resolver',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpoption/phpoption' => 
        array (
          'pretty_version' => '1.9.5',
          'version' => '1.9.5.0',
          'reference' => '75365b91986c2405cf5e1e012c5595cd487a98be',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phpoption/phpoption',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'phpstan/phpdoc-parser' => 
        array (
          'pretty_version' => '2.3.2',
          'version' => '2.3.2.0',
          'reference' => 'a004701b11273a26cd7955a61d67a7f1e525a45a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phpstan/phpdoc-parser',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpstan/phpstan' => 
        array (
          'pretty_version' => '2.1.47',
          'version' => '2.1.47.0',
          'reference' => '79015445d8bd79e62b29140f12e5bfced1dcca65',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phpstan/phpstan',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpunit/php-code-coverage' => 
        array (
          'pretty_version' => '12.5.6',
          'version' => '12.5.6.0',
          'reference' => '876099a072646c7745f673d7aeab5382c4439691',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phpunit/php-code-coverage',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpunit/php-file-iterator' => 
        array (
          'pretty_version' => '6.0.1',
          'version' => '6.0.1.0',
          'reference' => '3d1cd096ef6bea4bf2762ba586e35dbd317cbfd5',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phpunit/php-file-iterator',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpunit/php-invoker' => 
        array (
          'pretty_version' => '6.0.0',
          'version' => '6.0.0.0',
          'reference' => '12b54e689b07a25a9b41e57736dfab6ec9ae5406',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phpunit/php-invoker',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpunit/php-text-template' => 
        array (
          'pretty_version' => '5.0.0',
          'version' => '5.0.0.0',
          'reference' => 'e1367a453f0eda562eedb4f659e13aa900d66c53',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phpunit/php-text-template',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpunit/php-timer' => 
        array (
          'pretty_version' => '8.0.0',
          'version' => '8.0.0.0',
          'reference' => 'f258ce36aa457f3aa3339f9ed4c81fc66dc8c2cc',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phpunit/php-timer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpunit/phpunit' => 
        array (
          'pretty_version' => '12.5.16',
          'version' => '12.5.16.0',
          'reference' => 'b2429f58ae75cae980b5bb9873abe4de6aac8b58',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../phpunit/phpunit',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'predis/predis' => 
        array (
          'pretty_version' => 'v3.4.2',
          'version' => '3.4.2.0',
          'reference' => '2033429520d8997a7815a2485f56abe6d2d0e075',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../predis/predis',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/cache' => 
        array (
          'pretty_version' => '3.0.0',
          'version' => '3.0.0.0',
          'reference' => 'aa5030cfa5405eccfdcb1083ce040c2cb8d253bf',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../psr/cache',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/clock' => 
        array (
          'pretty_version' => '1.0.0',
          'version' => '1.0.0.0',
          'reference' => 'e41a24703d4560fd0acb709162f73b8adfc3aa0d',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../psr/clock',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/clock-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0',
          ),
        ),
        'psr/container' => 
        array (
          'pretty_version' => '2.0.2',
          'version' => '2.0.2.0',
          'reference' => 'c71ecc56dfe541dbd90c5360474fbc405f8d5963',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../psr/container',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/container-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.1|2.0',
          ),
        ),
        'psr/event-dispatcher' => 
        array (
          'pretty_version' => '1.0.0',
          'version' => '1.0.0.0',
          'reference' => 'dbefd12671e8a14ec7f180cab83036ed26714bb0',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../psr/event-dispatcher',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/event-dispatcher-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0',
          ),
        ),
        'psr/http-client' => 
        array (
          'pretty_version' => '1.0.3',
          'version' => '1.0.3.0',
          'reference' => 'bb5906edc1c324c9a05aa0873d40117941e5fa90',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../psr/http-client',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/http-client-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0',
          ),
        ),
        'psr/http-factory' => 
        array (
          'pretty_version' => '1.1.0',
          'version' => '1.1.0.0',
          'reference' => '2b4765fddfe3b508ac62f829e852b1501d3f6e8a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../psr/http-factory',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/http-factory-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0',
            1 => '^1.0',
          ),
        ),
        'psr/http-message' => 
        array (
          'pretty_version' => '2.0',
          'version' => '2.0.0.0',
          'reference' => '402d35bcb92c70c026d1a6a9883f06b2ead23d71',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../psr/http-message',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/http-message-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0',
            1 => '^1.1 || ^2.0',
          ),
        ),
        'psr/log' => 
        array (
          'pretty_version' => '3.0.2',
          'version' => '3.0.2.0',
          'reference' => 'f16e1d5863e37f8d8c2a01719f5b34baa2b714d3',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../psr/log',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/log-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0|2.0|3.0',
            1 => '3.0.0',
          ),
        ),
        'psr/simple-cache' => 
        array (
          'pretty_version' => '3.0.0',
          'version' => '3.0.0.0',
          'reference' => '764e0b3939f5ca87cb904f570ef9be2d78a07865',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../psr/simple-cache',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/simple-cache-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0|2.0|3.0',
          ),
        ),
        'psy/psysh' => 
        array (
          'pretty_version' => 'v0.12.22',
          'version' => '0.12.22.0',
          'reference' => '3be75d5b9244936dd4ac62ade2bfb004d13acf0f',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../psy/psysh',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'pusher/pusher-php-server' => 
        array (
          'pretty_version' => '7.2.7',
          'version' => '7.2.7.0',
          'reference' => '148b0b5100d000ed57195acdf548a2b1b38ee3f7',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../pusher/pusher-php-server',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'ralouphie/getallheaders' => 
        array (
          'pretty_version' => '3.0.3',
          'version' => '3.0.3.0',
          'reference' => '120b605dfeb996808c31b6477290a714d356e822',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../ralouphie/getallheaders',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'ramsey/collection' => 
        array (
          'pretty_version' => '2.1.1',
          'version' => '2.1.1.0',
          'reference' => '344572933ad0181accbf4ba763e85a0306a8c5e2',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../ramsey/collection',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'ramsey/uuid' => 
        array (
          'pretty_version' => '4.9.2',
          'version' => '4.9.2.0',
          'reference' => '8429c78ca35a09f27565311b98101e2826affde0',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../ramsey/uuid',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'ratchet/rfc6455' => 
        array (
          'pretty_version' => 'v0.4.0',
          'version' => '0.4.0.0',
          'reference' => '859d95f85dda0912c6d5b936d036d044e3af47ef',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../ratchet/rfc6455',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'react/cache' => 
        array (
          'pretty_version' => 'v1.2.0',
          'version' => '1.2.0.0',
          'reference' => 'd47c472b64aa5608225f47965a484b75c7817d5b',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../react/cache',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'react/dns' => 
        array (
          'pretty_version' => 'v1.14.0',
          'version' => '1.14.0.0',
          'reference' => '7562c05391f42701c1fccf189c8225fece1cd7c3',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../react/dns',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'react/event-loop' => 
        array (
          'pretty_version' => 'v1.6.0',
          'version' => '1.6.0.0',
          'reference' => 'ba276bda6083df7e0050fd9b33f66ad7a4ac747a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../react/event-loop',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'react/promise' => 
        array (
          'pretty_version' => 'v3.3.0',
          'version' => '3.3.0.0',
          'reference' => '23444f53a813a3296c1368bb104793ce8d88f04a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../react/promise',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'react/promise-timer' => 
        array (
          'pretty_version' => 'v1.11.0',
          'version' => '1.11.0.0',
          'reference' => '4f70306ed66b8b44768941ca7f142092600fafc1',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../react/promise-timer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'react/socket' => 
        array (
          'pretty_version' => 'v1.17.0',
          'version' => '1.17.0.0',
          'reference' => 'ef5b17b81f6f60504c539313f94f2d826c5faa08',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../react/socket',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'react/stream' => 
        array (
          'pretty_version' => 'v1.4.0',
          'version' => '1.4.0.0',
          'reference' => '1e5b0acb8fe55143b5b426817155190eb6f5b18d',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../react/stream',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'rhumsaa/uuid' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => '4.9.2',
          ),
        ),
        'rmsramos/activitylog' => 
        array (
          'pretty_version' => 'v2.0.0',
          'version' => '2.0.0.0',
          'reference' => '05b2e2f32c0866d2e914dec08911aaeb214ed54c',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../rmsramos/activitylog',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'ryangjchandler/blade-capture-directive' => 
        array (
          'pretty_version' => 'v1.1.1',
          'version' => '1.1.1.0',
          'reference' => '3f9e80b56ff60b78755ef320e3e16d88850101d6',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../ryangjchandler/blade-capture-directive',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'sabberworm/php-css-parser' => 
        array (
          'pretty_version' => 'v9.3.0',
          'version' => '9.3.0.0',
          'reference' => '88dbd0f7f91abbfe4402d0a3071e9ff4d81ed949',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sabberworm/php-css-parser',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'scrivo/highlight.php' => 
        array (
          'pretty_version' => 'v9.18.1.10',
          'version' => '9.18.1.10',
          'reference' => '850f4b44697a2552e892ffe71490ba2733c2fc6e',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../scrivo/highlight.php',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'sebastian/cli-parser' => 
        array (
          'pretty_version' => '4.2.0',
          'version' => '4.2.0.0',
          'reference' => '90f41072d220e5c40df6e8635f5dafba2d9d4d04',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sebastian/cli-parser',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/comparator' => 
        array (
          'pretty_version' => '7.1.6',
          'version' => '7.1.6.0',
          'reference' => 'c769009dee98f494e0edc3fd4f4087501688f11e',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sebastian/comparator',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/complexity' => 
        array (
          'pretty_version' => '5.0.0',
          'version' => '5.0.0.0',
          'reference' => 'bad4316aba5303d0221f43f8cee37eb58d384bbb',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sebastian/complexity',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/diff' => 
        array (
          'pretty_version' => '7.0.0',
          'version' => '7.0.0.0',
          'reference' => '7ab1ea946c012266ca32390913653d844ecd085f',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sebastian/diff',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/environment' => 
        array (
          'pretty_version' => '8.0.4',
          'version' => '8.0.4.0',
          'reference' => '7b8842c2d8e85d0c3a5831236bf5869af6ab2a11',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sebastian/environment',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/exporter' => 
        array (
          'pretty_version' => '7.0.2',
          'version' => '7.0.2.0',
          'reference' => '016951ae10980765e4e7aee491eb288c64e505b7',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sebastian/exporter',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/global-state' => 
        array (
          'pretty_version' => '8.0.2',
          'version' => '8.0.2.0',
          'reference' => 'ef1377171613d09edd25b7816f05be8313f9115d',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sebastian/global-state',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/lines-of-code' => 
        array (
          'pretty_version' => '4.0.0',
          'version' => '4.0.0.0',
          'reference' => '97ffee3bcfb5805568d6af7f0f893678fc076d2f',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sebastian/lines-of-code',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/object-enumerator' => 
        array (
          'pretty_version' => '7.0.0',
          'version' => '7.0.0.0',
          'reference' => '1effe8e9b8e068e9ae228e542d5d11b5d16db894',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sebastian/object-enumerator',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/object-reflector' => 
        array (
          'pretty_version' => '5.0.0',
          'version' => '5.0.0.0',
          'reference' => '4bfa827c969c98be1e527abd576533293c634f6a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sebastian/object-reflector',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/recursion-context' => 
        array (
          'pretty_version' => '7.0.1',
          'version' => '7.0.1.0',
          'reference' => '0b01998a7d5b1f122911a66bebcb8d46f0c82d8c',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sebastian/recursion-context',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/type' => 
        array (
          'pretty_version' => '6.0.3',
          'version' => '6.0.3.0',
          'reference' => 'e549163b9760b8f71f191651d22acf32d56d6d4d',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sebastian/type',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/version' => 
        array (
          'pretty_version' => '6.0.0',
          'version' => '6.0.0.0',
          'reference' => '3e6ccf7657d4f0a59200564b08cead899313b53c',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../sebastian/version',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'spatie/color' => 
        array (
          'pretty_version' => '1.8.0',
          'version' => '1.8.0.0',
          'reference' => '142af7fec069a420babea80a5412eb2f646dcd8c',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../spatie/color',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'spatie/image' => 
        array (
          'pretty_version' => '3.9.4',
          'version' => '3.9.4.0',
          'reference' => '6a322b5e9268e3903d4fb6e1ff08b7dcc3aa9429',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../spatie/image',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'spatie/image-optimizer' => 
        array (
          'pretty_version' => '1.8.1',
          'version' => '1.8.1.0',
          'reference' => '2ad9ac7c19501739183359ae64ea6c15869c23d9',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../spatie/image-optimizer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'spatie/invade' => 
        array (
          'pretty_version' => '2.1.0',
          'version' => '2.1.0.0',
          'reference' => 'b920f6411d21df4e8610a138e2e87ae4957d7f63',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../spatie/invade',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'spatie/laravel-activitylog' => 
        array (
          'pretty_version' => '4.12.3',
          'version' => '4.12.3.0',
          'reference' => '2a2024fcac05628b0d1bfdbb1b94dda8b0661dc0',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../spatie/laravel-activitylog',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'spatie/laravel-medialibrary' => 
        array (
          'pretty_version' => '11.21.0',
          'version' => '11.21.0.0',
          'reference' => 'd6e2595033ffd130d4dd5d124510ab3304794c44',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../spatie/laravel-medialibrary',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'spatie/laravel-package-tools' => 
        array (
          'pretty_version' => '1.93.0',
          'version' => '1.93.0.0',
          'reference' => '0d097bce95b2bf6802fb1d83e1e753b0f5a948e7',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../spatie/laravel-package-tools',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'spatie/once' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => '*',
          ),
        ),
        'spatie/shiki-php' => 
        array (
          'pretty_version' => '2.3.3',
          'version' => '2.3.3.0',
          'reference' => '9d50ff4d9825d87d3283a6695c65ae9c3c3caa6b',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../spatie/shiki-php',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'spatie/simple-excel' => 
        array (
          'pretty_version' => '3.9.0',
          'version' => '3.9.0.0',
          'reference' => '67095053ff6037284fd213abd84259ea4faca7aa',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../spatie/simple-excel',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'spatie/temporary-directory' => 
        array (
          'pretty_version' => '2.3.1',
          'version' => '2.3.1.0',
          'reference' => '662e481d6ec07ef29fd05010433428851a42cd07',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../spatie/temporary-directory',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'staabm/side-effects-detector' => 
        array (
          'pretty_version' => '1.0.5',
          'version' => '1.0.5.0',
          'reference' => 'd8334211a140ce329c13726d4a715adbddd0a163',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../staabm/side-effects-detector',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'symfony/clock' => 
        array (
          'pretty_version' => 'v8.0.8',
          'version' => '8.0.8.0',
          'reference' => 'b55a638b189a6faa875e0ccdb00908fb87af95b3',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/clock',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/console' => 
        array (
          'pretty_version' => 'v7.4.8',
          'version' => '7.4.8.0',
          'reference' => '1e92e39c51f95b88e3d66fa2d9f06d1fb45dd707',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/console',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/css-selector' => 
        array (
          'pretty_version' => 'v8.0.8',
          'version' => '8.0.8.0',
          'reference' => '8db1c00226a94d8ab6aa89d9224eeee91e2ea2ed',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/css-selector',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/deprecation-contracts' => 
        array (
          'pretty_version' => 'v3.6.0',
          'version' => '3.6.0.0',
          'reference' => '63afe740e99a13ba87ec199bb07bbdee937a5b62',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/deprecation-contracts',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/error-handler' => 
        array (
          'pretty_version' => 'v7.4.8',
          'version' => '7.4.8.0',
          'reference' => '8dd79d8af777ee6cba2fd4d98da6ffb839f3c0fa',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/error-handler',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/event-dispatcher' => 
        array (
          'pretty_version' => 'v8.0.8',
          'version' => '8.0.8.0',
          'reference' => 'f662acc6ab22a3d6d716dcb44c381c6002940df6',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/event-dispatcher',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/event-dispatcher-contracts' => 
        array (
          'pretty_version' => 'v3.6.0',
          'version' => '3.6.0.0',
          'reference' => '59eb412e93815df44f05f342958efa9f46b1e586',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/event-dispatcher-contracts',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/event-dispatcher-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '2.0|3.0',
          ),
        ),
        'symfony/finder' => 
        array (
          'pretty_version' => 'v7.4.8',
          'version' => '7.4.8.0',
          'reference' => 'e0be088d22278583a82da281886e8c3592fbf149',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/finder',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/html-sanitizer' => 
        array (
          'pretty_version' => 'v7.4.8',
          'version' => '7.4.8.0',
          'reference' => '9a79c53c4bf0a8a7b0d3d917fe03eda605ea6438',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/html-sanitizer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/http-foundation' => 
        array (
          'pretty_version' => 'v7.4.8',
          'version' => '7.4.8.0',
          'reference' => '9381209597ec66c25be154cbf2289076e64d1eab',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/http-foundation',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/http-kernel' => 
        array (
          'pretty_version' => 'v7.4.8',
          'version' => '7.4.8.0',
          'reference' => '017e76ad089bac281553389269e259e155935e1a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/http-kernel',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/mailer' => 
        array (
          'pretty_version' => 'v7.4.8',
          'version' => '7.4.8.0',
          'reference' => 'f6ea532250b476bfc1b56699b388a1bdbf168f62',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/mailer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/mime' => 
        array (
          'pretty_version' => 'v7.4.8',
          'version' => '7.4.8.0',
          'reference' => '6df02f99998081032da3407a8d6c4e1dcb5d4379',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/mime',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-ctype' => 
        array (
          'pretty_version' => 'v1.36.0',
          'version' => '1.36.0.0',
          'reference' => '141046a8f9477948ff284fa65be2095baafb94f2',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/polyfill-ctype',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-intl-grapheme' => 
        array (
          'pretty_version' => 'v1.36.0',
          'version' => '1.36.0.0',
          'reference' => 'ad1b7b9092976d6c948b8a187cec9faaea9ec1df',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/polyfill-intl-grapheme',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-intl-idn' => 
        array (
          'pretty_version' => 'v1.36.0',
          'version' => '1.36.0.0',
          'reference' => '9614ac4d8061dc257ecc64cba1b140873dce8ad3',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/polyfill-intl-idn',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-intl-normalizer' => 
        array (
          'pretty_version' => 'v1.36.0',
          'version' => '1.36.0.0',
          'reference' => '3833d7255cc303546435cb650316bff708a1c75c',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/polyfill-intl-normalizer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-mbstring' => 
        array (
          'pretty_version' => 'v1.36.0',
          'version' => '1.36.0.0',
          'reference' => '6a21eb99c6973357967f6ce3708cd55a6bec6315',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/polyfill-mbstring',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-php80' => 
        array (
          'pretty_version' => 'v1.36.0',
          'version' => '1.36.0.0',
          'reference' => 'dfb55726c3a76ea3b6459fcfda1ec2d80a682411',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/polyfill-php80',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-php83' => 
        array (
          'pretty_version' => 'v1.36.0',
          'version' => '1.36.0.0',
          'reference' => '3600c2cb22399e25bb226e4a135ce91eeb2a6149',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/polyfill-php83',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-php84' => 
        array (
          'pretty_version' => 'v1.36.0',
          'version' => '1.36.0.0',
          'reference' => '88486db2c389b290bf87ff1de7ebc1e13e42bb06',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/polyfill-php84',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-php85' => 
        array (
          'pretty_version' => 'v1.36.0',
          'version' => '1.36.0.0',
          'reference' => '2c408a6bb0313e6001a83628dc5506100474254e',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/polyfill-php85',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-uuid' => 
        array (
          'pretty_version' => 'v1.36.0',
          'version' => '1.36.0.0',
          'reference' => '26dfec253c4cf3e51b541b52ddf7e42cb0908e94',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/polyfill-uuid',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/process' => 
        array (
          'pretty_version' => 'v7.4.8',
          'version' => '7.4.8.0',
          'reference' => '60f19cd3badc8de688421e21e4305eba50f8089a',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/process',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/psr-http-message-bridge' => 
        array (
          'pretty_version' => 'v8.0.8',
          'version' => '8.0.8.0',
          'reference' => '94facc221260c1d5f20e31ee43cd6c6a824b4a19',
          'type' => 'symfony-bridge',
          'install_path' => '/app/vendor/composer/../symfony/psr-http-message-bridge',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/routing' => 
        array (
          'pretty_version' => 'v7.4.8',
          'version' => '7.4.8.0',
          'reference' => '9608de9873ec86e754fb6c0a0fa7e5f1a960eb6b',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/routing',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/service-contracts' => 
        array (
          'pretty_version' => 'v3.6.1',
          'version' => '3.6.1.0',
          'reference' => '45112560a3ba2d715666a509a0bc9521d10b6c43',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/service-contracts',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/string' => 
        array (
          'pretty_version' => 'v8.0.8',
          'version' => '8.0.8.0',
          'reference' => 'ae9488f874d7603f9d2dfbf120203882b645d963',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/string',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/translation' => 
        array (
          'pretty_version' => 'v8.0.8',
          'version' => '8.0.8.0',
          'reference' => '27c03ae3940de24ba2f71cfdbac824f2aa1fdf2f',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/translation',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/translation-contracts' => 
        array (
          'pretty_version' => 'v3.6.1',
          'version' => '3.6.1.0',
          'reference' => '65a8bc82080447fae78373aa10f8d13b38338977',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/translation-contracts',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/translation-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '2.3|3.0',
          ),
        ),
        'symfony/uid' => 
        array (
          'pretty_version' => 'v7.4.8',
          'version' => '7.4.8.0',
          'reference' => '6883ebdf7bf6a12b37519dbc0df62b0222401b56',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/uid',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/var-dumper' => 
        array (
          'pretty_version' => 'v7.4.8',
          'version' => '7.4.8.0',
          'reference' => '9510c3966f749a1d1ff0059e1eabef6cc621e7fd',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../symfony/var-dumper',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'ta-tikoma/phpunit-architecture-test' => 
        array (
          'pretty_version' => '0.8.7',
          'version' => '0.8.7.0',
          'reference' => '1248f3f506ca9641d4f68cebcd538fa489754db8',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../ta-tikoma/phpunit-architecture-test',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'thecodingmachine/safe' => 
        array (
          'pretty_version' => 'v3.4.0',
          'version' => '3.4.0.0',
          'reference' => '705683a25bacf0d4860c7dea4d7947bfd09eea19',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../thecodingmachine/safe',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'theseer/tokenizer' => 
        array (
          'pretty_version' => '2.0.1',
          'version' => '2.0.1.0',
          'reference' => '7989e43bf381af0eac72e4f0ca5bcbfa81658be4',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../theseer/tokenizer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'tijsverkoyen/css-to-inline-styles' => 
        array (
          'pretty_version' => 'v2.4.0',
          'version' => '2.4.0.0',
          'reference' => 'f0292ccf0ec75843d65027214426b6b163b48b41',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../tijsverkoyen/css-to-inline-styles',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'ueberdosis/tiptap-php' => 
        array (
          'pretty_version' => '2.1.0',
          'version' => '2.1.0.0',
          'reference' => '6ea321fa665080e1a72ac5f52dfab19f6a292e2d',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../ueberdosis/tiptap-php',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'vlucas/phpdotenv' => 
        array (
          'pretty_version' => 'v5.6.3',
          'version' => '5.6.3.0',
          'reference' => '955e7815d677a3eaa7075231212f2110983adecc',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../vlucas/phpdotenv',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'voku/portable-ascii' => 
        array (
          'pretty_version' => '2.0.3',
          'version' => '2.0.3.0',
          'reference' => 'b1d923f88091c6bf09699efcd7c8a1b1bfd7351d',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../voku/portable-ascii',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'webmozart/assert' => 
        array (
          'pretty_version' => '2.3.0',
          'version' => '2.3.0.0',
          'reference' => 'eb0d790f735ba6cff25c683a85a1da0eadeff9e4',
          'type' => 'library',
          'install_path' => '/app/vendor/composer/../webmozart/assert',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
      ),
    ),
  ),
  'executedFilesHashes' => 
  array (
    '/app/vendor/larastan/larastan/bootstrap.php' => '5a3eacbf63b3e41659adfee92facededf8e020a932800f93c9a8b0e67f235805',
    'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/Attribute85.php' => 'cb8b31e82c61ce197871c9e8a6f122256751f2ab606dd2be90846d4fa5f8933e',
    'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionAttribute.php' => 'c0068e383717870a304781d462f7e2afe1c6f24e9133851852a2aca96b4fa26f',
    'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionIntersectionType.php' => '65fe0a8bc6fe285d8ddc8798ab5b9299920af70db5ad74596bc08df823e7c5d9',
    'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionUnionType.php' => '1e2fe940e4ba4e00d9ee6adb2af3ee1bf333e6f8afe61c61deb038886d293427',
  ),
  'phpExtensions' => 
  array (
    0 => 'Core',
    1 => 'PDO',
    2 => 'Phar',
    3 => 'Reflection',
    4 => 'SPL',
    5 => 'SimpleXML',
    6 => 'Zend OPcache',
    7 => 'bcmath',
    8 => 'ctype',
    9 => 'curl',
    10 => 'date',
    11 => 'dom',
    12 => 'fileinfo',
    13 => 'filter',
    14 => 'gd',
    15 => 'hash',
    16 => 'iconv',
    17 => 'intl',
    18 => 'json',
    19 => 'libxml',
    20 => 'mbstring',
    21 => 'mysqlnd',
    22 => 'openssl',
    23 => 'pcntl',
    24 => 'pcre',
    25 => 'pdo_pgsql',
    26 => 'pdo_sqlite',
    27 => 'posix',
    28 => 'random',
    29 => 'readline',
    30 => 'redis',
    31 => 'session',
    32 => 'sodium',
    33 => 'sqlite3',
    34 => 'standard',
    35 => 'tokenizer',
    36 => 'xml',
    37 => 'xmlreader',
    38 => 'xmlwriter',
    39 => 'zip',
    40 => 'zlib',
  ),
  'stubFiles' => 
  array (
  ),
  'level' => '6',
),
	'projectExtensionFiles' => array (
),
	'errorsCallback' => static function (): array { return array (
  '/app/app/Filament/Pages/Auth/Login.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Parameter #1 $modelOrId of method Spatie\\Activitylog\\ActivityLogger::causedBy() expects Illuminate\\Database\\Eloquent\\Model|int|string|null, Illuminate\\Contracts\\Auth\\Authenticatable given.',
       'file' => '/app/app/Filament/Pages/Auth/Login.php',
       'line' => 446,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Pages/Auth/Login.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 445,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'argument.type',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    1 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Parameter #1 $model of method Spatie\\Activitylog\\ActivityLogger::performedOn() expects Illuminate\\Database\\Eloquent\\Model, Illuminate\\Contracts\\Auth\\Authenticatable given.',
       'file' => '/app/app/Filament/Pages/Auth/Login.php',
       'line' => 447,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Pages/Auth/Login.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 445,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'argument.type',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    2 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Parameter #1 $modelOrId of method Spatie\\Activitylog\\ActivityLogger::causedBy() expects Illuminate\\Database\\Eloquent\\Model|int|string|null, Illuminate\\Contracts\\Auth\\Authenticatable given.',
       'file' => '/app/app/Filament/Pages/Auth/Login.php',
       'line' => 597,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Pages/Auth/Login.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 596,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'argument.type',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    3 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Parameter #1 $model of method Spatie\\Activitylog\\ActivityLogger::performedOn() expects Illuminate\\Database\\Eloquent\\Model, Illuminate\\Contracts\\Auth\\Authenticatable given.',
       'file' => '/app/app/Filament/Pages/Auth/Login.php',
       'line' => 598,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Pages/Auth/Login.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 596,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'argument.type',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/app/app/Filament/Pages/Auth/PasswordReset/RequestPasswordReset.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Call to function method_exists() with Illuminate\\Contracts\\Auth\\CanResetPassword and \'notify\' will always evaluate to true.',
       'file' => '/app/app/Filament/Pages/Auth/PasswordReset/RequestPasswordReset.php',
       'line' => 289,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Pages/Auth/PasswordReset/RequestPasswordReset.php',
       'traitFilePath' => NULL,
       'tip' => 'If Filament\\Models\\Contracts\\FilamentUser::canAccessPanel() is impure, add <fg=cyan>@phpstan-impure</> PHPDoc tag above its declaration. Learn more: <fg=cyan>https://phpstan.org/blog/remembering-and-forgetting-returned-values</>',
       'nodeLine' => 289,
       'nodeType' => 'PhpParser\\Node\\Expr\\FuncCall',
       'identifier' => 'function.alreadyNarrowedType',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Property App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage::$data type has no value type specified in iterable type array.',
       'file' => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
       'line' => 63,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
       'traitFilePath' => NULL,
       'tip' => 'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
       'nodeLine' => 63,
       'nodeType' => 'PHPStan\\Node\\ClassPropertyNode',
       'identifier' => 'missingType.iterableValue',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    1 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Access to an undefined property App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage::$form.',
       'file' => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
       'line' => 73,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
       'traitFilePath' => NULL,
       'tip' => 'Learn more: <fg=cyan>https://phpstan.org/blog/solving-phpstan-access-to-undefined-property</>',
       'nodeLine' => 73,
       'nodeType' => 'PhpParser\\Node\\Expr\\PropertyFetch',
       'identifier' => 'property.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    2 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Access to an undefined property App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage::$form.',
       'file' => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
       'line' => 131,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
       'traitFilePath' => NULL,
       'tip' => 'Learn more: <fg=cyan>https://phpstan.org/blog/solving-phpstan-access-to-undefined-property</>',
       'nodeLine' => 131,
       'nodeType' => 'PhpParser\\Node\\Expr\\PropertyFetch',
       'identifier' => 'property.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/app/app/Filament/Public/Pages/VendorRegistrationSuccessPage.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Access to an undefined property App\\Filament\\Public\\Pages\\VendorRegistrationSuccessPage::$form.',
       'file' => '/app/app/Filament/Public/Pages/VendorRegistrationSuccessPage.php',
       'line' => 43,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Public/Pages/VendorRegistrationSuccessPage.php',
       'traitFilePath' => NULL,
       'tip' => 'Learn more: <fg=cyan>https://phpstan.org/blog/solving-phpstan-access-to-undefined-property</>',
       'nodeLine' => 43,
       'nodeType' => 'PhpParser\\Node\\Expr\\PropertyFetch',
       'identifier' => 'property.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/app/app/Filament/Resources/MasterVendorResource.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Access to an undefined property App\\Models\\MasterVendor::$phone.',
       'file' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'line' => 859,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'traitFilePath' => NULL,
       'tip' => 'Learn more: <fg=cyan>https://phpstan.org/blog/solving-phpstan-access-to-undefined-property</>',
       'nodeLine' => 859,
       'nodeType' => 'PhpParser\\Node\\Expr\\PropertyFetch',
       'identifier' => 'property.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    1 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Parameter #1 $callback of method Illuminate\\Support\\Collection<(int|string),Illuminate\\Database\\Eloquent\\Model>::each() expects callable(Illuminate\\Database\\Eloquent\\Model, int|string): mixed, Closure(App\\Models\\MasterVendor): bool given.',
       'file' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'line' => 1079,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 1079,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'argument.type',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    2 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Parameter #1 $callback of method Illuminate\\Support\\Collection<(int|string),Illuminate\\Database\\Eloquent\\Model>::each() expects callable(Illuminate\\Database\\Eloquent\\Model, int|string): mixed, Closure(App\\Models\\MasterVendor): bool given.',
       'file' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'line' => 1094,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 1094,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'argument.type',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    3 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Parameter #1 $callback of method Illuminate\\Support\\Collection<(int|string),Illuminate\\Database\\Eloquent\\Model>::each() expects callable(Illuminate\\Database\\Eloquent\\Model, int|string): mixed, Closure(App\\Models\\MasterVendor): bool given.',
       'file' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'line' => 1109,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 1109,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'argument.type',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    4 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Filament\\Resources\\MasterVendorResource::getEloquentQuery() return type with generic class Illuminate\\Database\\Eloquent\\Builder does not specify its types: TModel',
       'file' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'line' => 1194,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 1194,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    5 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Static method App\\Filament\\Resources\\MasterVendorResource::extractFirstExistingMediaPath() is unused.',
       'file' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'line' => 1525,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 50,
       'nodeType' => 'PHPStan\\Node\\ClassMethodsNode',
       'identifier' => 'method.unused',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    6 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Static method App\\Filament\\Resources\\MasterVendorResource::publicStorageUrl() is unused.',
       'file' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'line' => 1532,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 50,
       'nodeType' => 'PHPStan\\Node\\ClassMethodsNode',
       'identifier' => 'method.unused',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    7 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Static method App\\Filament\\Resources\\MasterVendorResource::isNewWithin24Hours() is unused.',
       'file' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'line' => 1568,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/MasterVendorResource.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 50,
       'nodeType' => 'PHPStan\\Node\\ClassMethodsNode',
       'identifier' => 'method.unused',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/app/app/Filament/Resources/MasterVendorResource/Pages/CreateMasterVendor.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Offset \'registration_source\' on non-empty-array on left side of ?? always exists and is not nullable.',
       'file' => '/app/app/Filament/Resources/MasterVendorResource/Pages/CreateMasterVendor.php',
       'line' => 23,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/MasterVendorResource/Pages/CreateMasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 23,
       'nodeType' => 'PhpParser\\Node\\Expr\\BinaryOp\\Coalesce',
       'identifier' => 'nullCoalesce.offset',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/app/app/Filament/Resources/UserResource.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Call to an undefined method Filament\\Forms\\Components\\FileUpload::hdOptimizedWebp().',
       'file' => '/app/app/Filament/Resources/UserResource.php',
       'line' => 61,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/UserResource.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 53,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'method.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    1 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Cannot call method format() on string.',
       'file' => '/app/app/Filament/Resources/UserResource.php',
       'line' => 254,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/UserResource.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 254,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'method.nonObject',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    2 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Call to an undefined method Filament\\Actions\\StaticAction::timelineIcons().',
       'file' => '/app/app/Filament/Resources/UserResource.php',
       'line' => 358,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/UserResource.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 352,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'method.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/app/app/Filament/Resources/UserResource/Pages/EditUser.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Access to an undefined property Illuminate\\Database\\Eloquent\\Model::$avatar.',
       'file' => '/app/app/Filament/Resources/UserResource/Pages/EditUser.php',
       'line' => 39,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/UserResource/Pages/EditUser.php',
       'traitFilePath' => NULL,
       'tip' => 'Learn more: <fg=cyan>https://phpstan.org/blog/solving-phpstan-access-to-undefined-property</>',
       'nodeLine' => 39,
       'nodeType' => 'PhpParser\\Node\\Expr\\PropertyFetch',
       'identifier' => 'property.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    1 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Using nullsafe property access "?->avatar" on left side of ?? is unnecessary. Use -> instead.',
       'file' => '/app/app/Filament/Resources/UserResource/Pages/EditUser.php',
       'line' => 39,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Filament/Resources/UserResource/Pages/EditUser.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 39,
       'nodeType' => 'PhpParser\\Node\\Expr\\BinaryOp\\Coalesce',
       'identifier' => 'nullsafe.neverNull',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/app/app/Http/Requests/VendorRegistrationRequest.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Http\\Requests\\VendorRegistrationRequest::rules() return type has no value type specified in iterable type array.',
       'file' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'line' => 20,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'traitFilePath' => NULL,
       'tip' => 'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
       'nodeLine' => 20,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.iterableValue',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    1 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Http\\Requests\\VendorRegistrationRequest::sanitize() has parameter $data with no value type specified in iterable type array.',
       'file' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'line' => 108,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'traitFilePath' => NULL,
       'tip' => 'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
       'nodeLine' => 108,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.iterableValue',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    2 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Http\\Requests\\VendorRegistrationRequest::sanitize() return type has no value type specified in iterable type array.',
       'file' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'line' => 108,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'traitFilePath' => NULL,
       'tip' => 'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
       'nodeLine' => 108,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.iterableValue',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    3 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Static method App\\Http\\Requests\\VendorRegistrationRequest::sanitizeHtml() is unused.',
       'file' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'line' => 161,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 13,
       'nodeType' => 'PHPStan\\Node\\ClassMethodsNode',
       'identifier' => 'method.unused',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    4 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Static method App\\Http\\Requests\\VendorRegistrationRequest::normalizePhone() is unused.',
       'file' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'line' => 170,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 13,
       'nodeType' => 'PHPStan\\Node\\ClassMethodsNode',
       'identifier' => 'method.unused',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    5 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Http\\Requests\\VendorRegistrationRequest::normalizeStringArray() return type has no value type specified in iterable type array.',
       'file' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'line' => 190,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'traitFilePath' => NULL,
       'tip' => 'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
       'nodeLine' => 190,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.iterableValue',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    6 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Http\\Requests\\VendorRegistrationRequest::sanitizeFleetDetails() return type has no value type specified in iterable type array.',
       'file' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'line' => 207,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'traitFilePath' => NULL,
       'tip' => 'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
       'nodeLine' => 207,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.iterableValue',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    7 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Http\\Requests\\VendorRegistrationRequest::sanitizePicDetails() return type has no value type specified in iterable type array.',
       'file' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'line' => 234,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Http/Requests/VendorRegistrationRequest.php',
       'traitFilePath' => NULL,
       'tip' => 'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
       'nodeLine' => 234,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.iterableValue',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/app/app/Models/MasterVendor.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::code() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 139,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 139,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    1 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::phone() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 146,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 146,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    2 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::bankAccountHolder() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 153,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 153,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    3 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::npwpFilePath() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 160,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 160,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    4 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::legalDocumentFiles() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 167,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 167,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    5 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::additionalDocuments() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 177,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 177,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    6 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::serviceTypes() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 187,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 187,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    7 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::workAreas() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 194,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 194,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    8 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::monitoringMethods() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 201,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 201,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    9 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::supportCustomers() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 208,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 208,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    10 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::fleetDetails() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 215,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 215,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    11 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::picDetails() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 222,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 222,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    12 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Access to an undefined property App\\Models\\MasterVendor::$npwp_file_path.',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 255,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => 'Learn more: <fg=cyan>https://phpstan.org/blog/solving-phpstan-access-to-undefined-property</>',
       'nodeLine' => 255,
       'nodeType' => 'PhpParser\\Node\\Expr\\PropertyFetch',
       'identifier' => 'property.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    13 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Access to an undefined property App\\Models\\MasterVendor::$npwp_file_path.',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 255,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => 'Learn more: <fg=cyan>https://phpstan.org/blog/solving-phpstan-access-to-undefined-property</>',
       'nodeLine' => 255,
       'nodeType' => 'PHPStan\\Node\\PropertyAssignNode',
       'identifier' => 'property.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    14 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Access to an undefined property App\\Models\\MasterVendor::$npwp_file_path.',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 287,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => 'Learn more: <fg=cyan>https://phpstan.org/blog/solving-phpstan-access-to-undefined-property</>',
       'nodeLine' => 287,
       'nodeType' => 'PhpParser\\Node\\Expr\\PropertyFetch',
       'identifier' => 'property.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    15 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::normalizeStoragePathArray() return type has no value type specified in iterable type array.',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 496,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => 'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
       'nodeLine' => 496,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.iterableValue',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    16 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::normalizeStringArray() return type has no value type specified in iterable type array.',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 513,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => 'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
       'nodeLine' => 513,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.iterableValue',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    17 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::normalizeFleetDetails() return type has no value type specified in iterable type array.',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 529,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => 'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
       'nodeLine' => 529,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.iterableValue',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    18 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\MasterVendor::normalizePicDetails() return type has no value type specified in iterable type array.',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 560,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => 'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
       'nodeLine' => 560,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.iterableValue',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    19 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Unsafe usage of new static().',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 861,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => 'See: https://phpstan.org/blog/solving-phpstan-error-unsafe-usage-of-new-static',
       'nodeLine' => 861,
       'nodeType' => 'PhpParser\\Node\\Expr\\New_',
       'identifier' => 'new.static',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    20 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Offset 1 on array{list<string>, list<non-empty-string>} on left side of ?? always exists and is not nullable.',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 884,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 884,
       'nodeType' => 'PhpParser\\Node\\Expr\\BinaryOp\\Coalesce',
       'identifier' => 'nullCoalesce.offset',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    21 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Using nullsafe property access "?->name" on left side of ?? is unnecessary. Use -> instead.',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 1022,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 1022,
       'nodeType' => 'PhpParser\\Node\\Expr\\BinaryOp\\Coalesce',
       'identifier' => 'nullsafe.neverNull',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    22 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Using nullsafe method call on non-nullable type Illuminate\\Http\\Request. Use -> instead.',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 1025,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 1025,
       'nodeType' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
       'identifier' => 'nullsafe.neverNull',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    23 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Using nullsafe method call on non-nullable type Illuminate\\Http\\Request. Use -> instead.',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 1026,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 1026,
       'nodeType' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
       'identifier' => 'nullsafe.neverNull',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    24 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Using nullsafe method call on non-nullable type Illuminate\\Http\\Request. Use -> instead.',
       'file' => '/app/app/Models/MasterVendor.php',
       'line' => 1027,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/MasterVendor.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 1027,
       'nodeType' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
       'identifier' => 'nullsafe.neverNull',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/app/app/Models/User.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'The @use tag of class App\\Models\\User describes Illuminate\\Database\\Eloquent\\Factories\\HasFactory but the class uses Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource.',
       'file' => '/app/app/Models/User.php',
       'line' => 25,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/User.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 25,
       'nodeType' => 'PhpParser\\Node\\Stmt\\TraitUse',
       'identifier' => 'generics.wrongParent',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    1 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Class App\\Models\\User uses generic trait Illuminate\\Database\\Eloquent\\Factories\\HasFactory but does not specify its types: TFactory',
       'file' => '/app/app/Models/User.php',
       'line' => 26,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/User.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 26,
       'nodeType' => 'PhpParser\\Node\\Stmt\\TraitUse',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    2 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\User::password() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/User.php',
       'line' => 72,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/User.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 72,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    3 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\User::avatar() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/User.php',
       'line' => 81,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/User.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 81,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    4 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Models\\User::phoneNumber() return type with generic class Illuminate\\Database\\Eloquent\\Casts\\Attribute does not specify its types: TGet, TSet',
       'file' => '/app/app/Models/User.php',
       'line' => 104,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/User.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 104,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    5 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Using nullsafe property access "?->name" on left side of ?? is unnecessary. Use -> instead.',
       'file' => '/app/app/Models/User.php',
       'line' => 355,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/User.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 355,
       'nodeType' => 'PhpParser\\Node\\Expr\\BinaryOp\\Coalesce',
       'identifier' => 'nullsafe.neverNull',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    6 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Using nullsafe method call on non-nullable type Illuminate\\Http\\Request. Use -> instead.',
       'file' => '/app/app/Models/User.php',
       'line' => 358,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/User.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 358,
       'nodeType' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
       'identifier' => 'nullsafe.neverNull',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    7 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Using nullsafe method call on non-nullable type Illuminate\\Http\\Request. Use -> instead.',
       'file' => '/app/app/Models/User.php',
       'line' => 359,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/User.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 359,
       'nodeType' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
       'identifier' => 'nullsafe.neverNull',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    8 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Using nullsafe method call on non-nullable type Illuminate\\Http\\Request. Use -> instead.',
       'file' => '/app/app/Models/User.php',
       'line' => 360,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Models/User.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 360,
       'nodeType' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
       'identifier' => 'nullsafe.neverNull',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/app/app/Providers/AppServiceProvider.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Negated boolean expression is always true.',
       'file' => '/app/app/Providers/AppServiceProvider.php',
       'line' => 279,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Providers/AppServiceProvider.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 279,
       'nodeType' => 'PhpParser\\Node\\Expr\\BooleanNot',
       'identifier' => 'booleanNot.alwaysTrue',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/app/app/Support/Filament/FilamentImageOptimizer.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Property App\\Support\\Filament\\FilamentImageOptimizer::$settings with generic class WeakMap does not specify its types: TKey, TValue',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 15,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 15,
       'nodeType' => 'PHPStan\\Node\\ClassPropertyNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    1 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Property App\\Support\\Filament\\FilamentImageOptimizer::$hookedComponents with generic class WeakMap does not specify its types: TKey, TValue',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 17,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 17,
       'nodeType' => 'PHPStan\\Node\\ClassPropertyNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    2 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 23,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 23,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    3 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this in PHPDoc tag @var does not exist.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 23,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 23,
       'nodeType' => 'PhpParser\\Node\\Stmt\\Expression',
       'identifier' => 'varTag.variableNotFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    4 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 24,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 24,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    5 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 25,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 25,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    6 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 27,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 27,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    7 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 32,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 32,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    8 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this in PHPDoc tag @var does not exist.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 32,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 32,
       'nodeType' => 'PhpParser\\Node\\Stmt\\Expression',
       'identifier' => 'varTag.variableNotFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    9 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 33,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 33,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    10 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 35,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 35,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    11 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 40,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 40,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    12 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this in PHPDoc tag @var does not exist.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 40,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 40,
       'nodeType' => 'PhpParser\\Node\\Stmt\\Expression',
       'identifier' => 'varTag.variableNotFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    13 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 41,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 41,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    14 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 43,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 43,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    15 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 48,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 48,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    16 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this in PHPDoc tag @var does not exist.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 48,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 48,
       'nodeType' => 'PhpParser\\Node\\Stmt\\Expression',
       'identifier' => 'varTag.variableNotFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    17 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 49,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 49,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    18 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 51,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 51,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    19 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 56,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 56,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    20 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this in PHPDoc tag @var does not exist.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 56,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 56,
       'nodeType' => 'PhpParser\\Node\\Stmt\\Expression',
       'identifier' => 'varTag.variableNotFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    21 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 58,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 58,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    22 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 63,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 63,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    23 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this in PHPDoc tag @var does not exist.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 63,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 63,
       'nodeType' => 'PhpParser\\Node\\Stmt\\Expression',
       'identifier' => 'varTag.variableNotFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    24 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 65,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 65,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    25 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 70,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 70,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    26 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this in PHPDoc tag @var does not exist.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 70,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 70,
       'nodeType' => 'PhpParser\\Node\\Stmt\\Return_',
       'identifier' => 'varTag.variableNotFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    27 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 78,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 78,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    28 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this in PHPDoc tag @var does not exist.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 78,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 78,
       'nodeType' => 'PhpParser\\Node\\Stmt\\If_',
       'identifier' => 'varTag.variableNotFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    29 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 82,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 82,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    30 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 84,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 84,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    31 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Call to an undefined method Filament\\Forms\\Components\\FileUpload::isSpatieComponent().',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 85,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 85,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'method.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    32 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Call to an undefined method Filament\\Forms\\Components\\FileUpload::processAndStoreSpatie().',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 86,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 86,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'method.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    33 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Call to an undefined method Filament\\Forms\\Components\\FileUpload::processAndStoreImage().',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 89,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 89,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'method.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    34 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 97,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 97,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    35 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 102,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 102,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    36 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this in PHPDoc tag @var does not match assigned variable $settings.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 102,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 102,
       'nodeType' => 'PhpParser\\Node\\Stmt\\Expression',
       'identifier' => 'varTag.differentVariable',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    37 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 104,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 104,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    38 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 105,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 105,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    39 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 106,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 106,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    40 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 107,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 107,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    41 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 110,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 110,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    42 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 138,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 138,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    43 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 139,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 139,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    44 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 144,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 144,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    45 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this in PHPDoc tag @var does not exist.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 149,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 149,
       'nodeType' => 'PhpParser\\Node\\Stmt\\If_',
       'identifier' => 'varTag.variableNotFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    46 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 153,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 153,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    47 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 155,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 155,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    48 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 156,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 156,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    49 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 157,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 157,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    50 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 158,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 158,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    51 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 161,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 161,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    52 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Strict comparison using === between non-falsy-string and \'\' will always evaluate to false.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 193,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 193,
       'nodeType' => 'PhpParser\\Node\\Expr\\BinaryOp\\Identical',
       'identifier' => 'identical.alwaysFalse',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    53 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 201,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 201,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    54 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 207,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 207,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    55 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 213,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 213,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    56 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this might not be defined.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 217,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 217,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    57 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this might not be defined.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 221,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 221,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    58 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this might not be defined.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 225,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 225,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    59 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Cannot call method getCollection() on class-string|object.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 230,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 230,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'method.nonObject',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    60 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Cannot call method getDiskName() on class-string|object.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 230,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 230,
       'nodeType' => 'PhpParser\\Node\\Expr\\MethodCall',
       'identifier' => 'method.nonObject',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    61 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this might not be defined.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 230,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 230,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    62 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this might not be defined.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 230,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 230,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    63 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 242,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 242,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    64 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $this in PHPDoc tag @var does not match assigned variable $storeMethod.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 242,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 242,
       'nodeType' => 'PhpParser\\Node\\Stmt\\Expression',
       'identifier' => 'varTag.differentVariable',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    65 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 245,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 245,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    66 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 247,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 247,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    67 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 249,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 249,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    68 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 249,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 249,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    69 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 250,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 250,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    70 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 256,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 256,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    71 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 257,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 257,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    72 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Undefined variable: $this',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 258,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 258,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    73 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Support\\Filament\\FilamentImageOptimizer::getSettings() return type has no value type specified in iterable type array.',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 263,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => 'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
       'nodeLine' => 263,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.iterableValue',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    74 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Support\\Filament\\FilamentImageOptimizer::getSettingsStore() return type with generic class WeakMap does not specify its types: TKey, TValue',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 286,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 286,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    75 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Method App\\Support\\Filament\\FilamentImageOptimizer::getHookedComponentsStore() return type with generic class WeakMap does not specify its types: TKey, TValue',
       'file' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'line' => 291,
       'canBeIgnored' => true,
       'filePath' => '/app/app/Support/Filament/FilamentImageOptimizer.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 291,
       'nodeType' => 'PHPStan\\Node\\InClassMethodNode',
       'identifier' => 'missingType.generics',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/app/config/media-library.php' => 
  array (
    0 => 
    \PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Class Spatie\\MediaLibraryPro\\Models\\TemporaryUpload not found.',
       'file' => '/app/config/media-library.php',
       'line' => 62,
       'canBeIgnored' => true,
       'filePath' => '/app/config/media-library.php',
       'traitFilePath' => NULL,
       'tip' => 'Learn more at https://phpstan.org/user-guide/discovering-symbols',
       'nodeLine' => 62,
       'nodeType' => 'PhpParser\\Node\\Expr\\ClassConstFetch',
       'identifier' => 'class.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
); },
	'locallyIgnoredErrorsCallback' => static function (): array { return array (
); },
	'linesToIgnore' => array (
),
	'unmatchedLineIgnores' => array (
),
	'collectedDataCallback' => static function (): array { return array (
  '/app/app/Events/VendorRegistered.php' => 
  array (
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Foundation\\Events\\Dispatchable',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Queue\\SerializesModels',
      ),
    ),
  ),
  '/app/app/Filament/Pages/Auth/Login.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Filament\\Pages\\Auth\\Login',
        1 => 'getHeading',
        2 => 'App\\Filament\\Pages\\Auth\\Login',
      ),
    ),
  ),
  '/app/app/Filament/Pages/Auth/PasswordReset/RequestPasswordReset.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\PossiblyPureFuncCallCollector' => 
    array (
      0 => 
      array (
        0 => 'call_user_func',
        1 => 290,
      ),
      1 => 
      array (
        0 => 'event',
        1 => 294,
      ),
    ),
  ),
  '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
        1 => 'getSlug',
        2 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
      ),
      1 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
        1 => 'getTitle',
        2 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
      ),
      2 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
        1 => 'getHeading',
        2 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
      ),
      3 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
        1 => 'getSubheading',
        2 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
      ),
      4 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
        1 => 'hasLogo',
        2 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
      ),
      5 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
        1 => 'emptyPicRow',
        2 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
      ),
      6 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
        1 => 'entityTypeOptions',
        2 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
      ),
      7 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
        1 => 'fleetOwnershipOptions',
        2 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
      ),
      8 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
        1 => 'serviceTypeOptions',
        2 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
      ),
      9 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
        1 => 'workAreaOptions',
        2 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
      ),
      10 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
        1 => 'monitoringMethodOptions',
        2 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
      ),
      11 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
        1 => 'supportCustomerOptions',
        2 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
      ),
      12 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
        1 => 'digitsOnlyInputAttributes',
        2 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureFuncCallCollector' => 
    array (
      0 => 
      array (
        0 => 'event',
        1 => 214,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\RateLimiter',
        1 => 'hit',
        2 => 183,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
      ),
      1 => 
      array (
        0 => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
      ),
      2 => 
      array (
        0 => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
      ),
    ),
  ),
  '/app/app/Filament/Public/Pages/VendorRegistrationSuccessPage.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\VendorRegistrationSuccessPage',
        1 => 'hasFullWidthFormActions',
        2 => 'App\\Filament\\Public\\Pages\\VendorRegistrationSuccessPage',
      ),
      1 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\VendorRegistrationSuccessPage',
        1 => 'hasLogo',
        2 => 'App\\Filament\\Public\\Pages\\VendorRegistrationSuccessPage',
      ),
      2 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\VendorRegistrationSuccessPage',
        1 => 'getTitle',
        2 => 'App\\Filament\\Public\\Pages\\VendorRegistrationSuccessPage',
      ),
      3 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\VendorRegistrationSuccessPage',
        1 => 'getHeading',
        2 => 'App\\Filament\\Public\\Pages\\VendorRegistrationSuccessPage',
      ),
      4 => 
      array (
        0 => 'App\\Filament\\Public\\Pages\\VendorRegistrationSuccessPage',
        1 => 'getSubheading',
        2 => 'App\\Filament\\Public\\Pages\\VendorRegistrationSuccessPage',
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
      ),
    ),
  ),
  '/app/app/Filament/Resources/MasterVendorResource.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource',
        1 => 'getRelations',
        2 => 'App\\Filament\\Resources\\MasterVendorResource',
      ),
      1 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource',
        1 => 'getGloballySearchableAttributes',
        2 => 'App\\Filament\\Resources\\MasterVendorResource',
      ),
      2 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource',
        1 => 'entityTypeOptions',
        2 => 'App\\Filament\\Resources\\MasterVendorResource',
      ),
      3 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource',
        1 => 'registrationSourceOptions',
        2 => 'App\\Filament\\Resources\\MasterVendorResource',
      ),
      4 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource',
        1 => 'fleetOwnershipOptions',
        2 => 'App\\Filament\\Resources\\MasterVendorResource',
      ),
      5 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource',
        1 => 'serviceTypeOptions',
        2 => 'App\\Filament\\Resources\\MasterVendorResource',
      ),
      6 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource',
        1 => 'workAreaOptions',
        2 => 'App\\Filament\\Resources\\MasterVendorResource',
      ),
      7 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource',
        1 => 'monitoringMethodOptions',
        2 => 'App\\Filament\\Resources\\MasterVendorResource',
      ),
      8 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource',
        1 => 'supportCustomerOptions',
        2 => 'App\\Filament\\Resources\\MasterVendorResource',
      ),
      9 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource',
        1 => 'standardDocumentFileTypes',
        2 => 'App\\Filament\\Resources\\MasterVendorResource',
      ),
      10 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource',
        1 => 'vendorStatusColor',
        2 => 'App\\Filament\\Resources\\MasterVendorResource',
      ),
      11 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource',
        1 => 'digitsOnlyInputAttributes',
        2 => 'App\\Filament\\Resources\\MasterVendorResource',
      ),
    ),
  ),
  '/app/app/Filament/Resources/MasterVendorResource/Pages/CreateMasterVendor.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource\\Pages\\CreateMasterVendor',
        1 => 'getCreatedNotificationTitle',
        2 => 'App\\Filament\\Resources\\MasterVendorResource\\Pages\\CreateMasterVendor',
      ),
    ),
  ),
  '/app/app/Filament/Resources/MasterVendorResource/Pages/EditMasterVendor.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Filament\\Resources\\MasterVendorResource\\Pages\\EditMasterVendor',
        1 => 'getSavedNotificationTitle',
        2 => 'App\\Filament\\Resources\\MasterVendorResource\\Pages\\EditMasterVendor',
      ),
    ),
  ),
  '/app/app/Filament/Resources/UserResource.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Filament\\Resources\\UserResource',
        1 => 'getRelations',
        2 => 'App\\Filament\\Resources\\UserResource',
      ),
      1 => 
      array (
        0 => 'App\\Filament\\Resources\\UserResource',
        1 => 'getGloballySearchableAttributes',
        2 => 'App\\Filament\\Resources\\UserResource',
      ),
    ),
  ),
  '/app/app/Filament/Resources/UserResource/Pages/CreateUser.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Filament\\Resources\\UserResource\\Pages\\CreateUser',
        1 => 'getCreatedNotificationTitle',
        2 => 'App\\Filament\\Resources\\UserResource\\Pages\\CreateUser',
      ),
    ),
  ),
  '/app/app/Filament/Resources/UserResource/Pages/EditUser.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Filament\\Resources\\UserResource\\Pages\\EditUser',
        1 => 'getSavedNotificationTitle',
        2 => 'App\\Filament\\Resources\\UserResource\\Pages\\EditUser',
      ),
    ),
  ),
  '/app/app/Http/Requests/VendorRegistrationRequest.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Http\\Requests\\VendorRegistrationRequest',
        1 => 'authorize',
        2 => 'App\\Http\\Requests\\VendorRegistrationRequest',
      ),
      1 => 
      array (
        0 => 'App\\Http\\Requests\\VendorRegistrationRequest',
        1 => 'messages',
        2 => 'App\\Http\\Requests\\VendorRegistrationRequest',
      ),
    ),
  ),
  '/app/app/Jobs/ProcessVendorRegisteredSideEffects.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 'App\\Jobs\\ProcessVendorRegisteredSideEffects',
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Mail',
        1 => 'raw',
        2 => 128,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Foundation\\Bus\\Dispatchable',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Queue\\InteractsWithQueue',
      ),
      2 => 
      array (
        0 => 'Illuminate\\Bus\\Queueable',
      ),
      3 => 
      array (
        0 => 'Illuminate\\Queue\\SerializesModels',
      ),
    ),
  ),
  '/app/app/Models/MasterVendor.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\MasterVendor',
        1 => 'casts',
        2 => 'App\\Models\\MasterVendor',
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureFuncCallCollector' => 
    array (
      0 => 
      array (
        0 => 'preg_match_all',
        1 => 883,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
      ),
      1 => 
      array (
        0 => 'Spatie\\Activitylog\\Traits\\LogsActivity',
      ),
      2 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
      ),
    ),
  ),
  '/app/app/Models/User.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\User',
        1 => 'casts',
        2 => 'App\\Models\\User',
      ),
      1 => 
      array (
        0 => 'App\\Models\\User',
        1 => 'defaultAvatarPath',
        2 => 'App\\Models\\User',
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
      2 => 
      array (
        0 => 'Spatie\\Activitylog\\Traits\\LogsActivity',
      ),
      3 => 
      array (
        0 => 'Illuminate\\Notifications\\Notifiable',
      ),
    ),
  ),
  '/app/app/Providers/AppServiceProvider.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\RateLimiter',
        1 => 'for',
        2 => 53,
      ),
      1 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\RateLimiter',
        1 => 'for',
        2 => 59,
      ),
      2 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\RateLimiter',
        1 => 'for',
        2 => 63,
      ),
    ),
  ),
  '/app/app/Providers/Filament/PublicVendorPanelProvider.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Route',
        1 => 'redirect',
        2 => 99,
      ),
    ),
  ),
  '/app/app/Providers/HorizonServiceProvider.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'define',
        2 => 30,
      ),
    ),
  ),
  '/app/routes/channels.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Broadcast',
        1 => 'channel',
        2 => 7,
      ),
    ),
  ),
  '/app/routes/web.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'welcome',
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Route',
        1 => 'get',
        2 => 7,
      ),
      1 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Route',
        1 => 'get',
        2 => 12,
      ),
      2 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Route',
        1 => 'get',
        2 => 13,
      ),
      3 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Route',
        1 => 'get',
        2 => 14,
      ),
      4 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Route',
        1 => 'get',
        2 => 16,
      ),
      5 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Route',
        1 => 'get',
        2 => 17,
      ),
      6 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Route',
        1 => 'get',
        2 => 18,
      ),
    ),
  ),
); },
	'dependencies' => array (
  '/app/app/Events/VendorRegistered.php' => 
  array (
    'fileHash' => 'e006684161617bc44539c40eb65dae55d19f1545fcdacfa9d1fefe33bba8966c',
    'dependentFiles' => 
    array (
      0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
      1 => '/app/app/Filament/Public/Pages/VendorRegistrationPage.php',
      2 => '/app/app/Providers/AppServiceProvider.php',
    ),
  ),
  '/app/app/Filament/Pages/Auth/Login.php' => 
  array (
    'fileHash' => 'b25a889a46231bc71bc0ea172602767c4c392624be885cbb20fc3af611de8b3a',
    'dependentFiles' => 
    array (
      0 => '/app/app/Providers/Filament/BackofficePanelProvider.php',
    ),
  ),
  '/app/app/Filament/Pages/Auth/PasswordReset/RequestPasswordReset.php' => 
  array (
    'fileHash' => 'e78bc498b5a9caf8bc9ecb274f17184ccf051c13a76cfdf6be644f56c6de76cd',
    'dependentFiles' => 
    array (
      0 => '/app/app/Providers/Filament/BackofficePanelProvider.php',
    ),
  ),
  '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php' => 
  array (
    'fileHash' => 'f3e9ca9e644a3a6ef36d6a1e6f8fcfcab39f338efbf4ba51918e7d3d64b7b703',
    'dependentFiles' => 
    array (
      0 => '/app/app/Providers/Filament/PublicVendorPanelProvider.php',
    ),
  ),
  '/app/app/Filament/Public/Pages/VendorRegistrationSuccessPage.php' => 
  array (
    'fileHash' => '787fb7e37dafc93873b51b918b3fbe5e52b1603bcfac448afdb78adb08d91ab2',
    'dependentFiles' => 
    array (
      0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
      1 => '/app/app/Providers/Filament/PublicVendorPanelProvider.php',
    ),
  ),
  '/app/app/Filament/Resources/MasterVendorResource.php' => 
  array (
    'fileHash' => 'ff118d13b8b905439971c63442435d396fc4ab1c6607a24ff0c33302b69da3bb',
    'dependentFiles' => 
    array (
      0 => '/app/app/Filament/Resources/MasterVendorResource/Pages/CreateMasterVendor.php',
      1 => '/app/app/Filament/Resources/MasterVendorResource/Pages/EditMasterVendor.php',
      2 => '/app/app/Filament/Resources/MasterVendorResource/Pages/ListMasterVendors.php',
      3 => '/app/app/Filament/Resources/MasterVendorResource/Pages/ViewMasterVendor.php',
    ),
  ),
  '/app/app/Filament/Resources/MasterVendorResource/Pages/CreateMasterVendor.php' => 
  array (
    'fileHash' => 'df109798a91c92c2c9129847080adf0f557c398f97b33c323c4106b2196200c7',
    'dependentFiles' => 
    array (
      0 => '/app/app/Filament/Resources/MasterVendorResource.php',
    ),
  ),
  '/app/app/Filament/Resources/MasterVendorResource/Pages/EditMasterVendor.php' => 
  array (
    'fileHash' => '82a3e372167082fa50ad78555f4a68a3b7c496faf6efc17e622dcf049cf321f7',
    'dependentFiles' => 
    array (
      0 => '/app/app/Filament/Resources/MasterVendorResource.php',
    ),
  ),
  '/app/app/Filament/Resources/MasterVendorResource/Pages/ListMasterVendors.php' => 
  array (
    'fileHash' => '94f25d4cc4d26f3717384bfb9182eec11f0e1f7b00b1c77e5908c8bdf9a0c96c',
    'dependentFiles' => 
    array (
      0 => '/app/app/Filament/Resources/MasterVendorResource.php',
    ),
  ),
  '/app/app/Filament/Resources/MasterVendorResource/Pages/ViewMasterVendor.php' => 
  array (
    'fileHash' => '24b5702e1b644c17f0913a08ce0d7678270a5b3bd88fb541f1f63579de1ca818',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/app/Filament/Resources/UserResource.php' => 
  array (
    'fileHash' => 'eca5fe6fb00987e12ebe5c271205d79ee344c251b01334080ea2c4ba2cc9b7f3',
    'dependentFiles' => 
    array (
      0 => '/app/app/Filament/Resources/UserResource/Pages/CreateUser.php',
      1 => '/app/app/Filament/Resources/UserResource/Pages/EditUser.php',
      2 => '/app/app/Filament/Resources/UserResource/Pages/ListUsers.php',
    ),
  ),
  '/app/app/Filament/Resources/UserResource/Pages/CreateUser.php' => 
  array (
    'fileHash' => '66cf7500c5de346b79775ce086ab8745883f79d29f2d4e4d92947d7c816a4ecd',
    'dependentFiles' => 
    array (
      0 => '/app/app/Filament/Resources/UserResource.php',
    ),
  ),
  '/app/app/Filament/Resources/UserResource/Pages/EditUser.php' => 
  array (
    'fileHash' => 'f2ce138bc6ece03b8c8bdbee28c25733d0676e84ac99c53dacb0ece7a632c43b',
    'dependentFiles' => 
    array (
      0 => '/app/app/Filament/Resources/UserResource.php',
    ),
  ),
  '/app/app/Filament/Resources/UserResource/Pages/ListUsers.php' => 
  array (
    'fileHash' => 'ee3769f66299cbcd8abab804ea9b809cc302920384e4b49dba49709660f4d02c',
    'dependentFiles' => 
    array (
      0 => '/app/app/Filament/Resources/UserResource.php',
    ),
  ),
  '/app/app/Http/Controllers/Controller.php' => 
  array (
    'fileHash' => '25d1c1ef8e6cc8a376553faacfba2b07d9dfaee9bdbb84f14f77517580e9deb1',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/app/Http/Requests/VendorRegistrationRequest.php' => 
  array (
    'fileHash' => '05890bc95a041fa3e561dadd42db454fab23f3303ea24aecbf1df268c28e3f8c',
    'dependentFiles' => 
    array (
      0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
      1 => '/app/app/Filament/Public/Pages/VendorRegistrationPage.php',
    ),
  ),
  '/app/app/Jobs/ProcessVendorRegisteredSideEffects.php' => 
  array (
    'fileHash' => '4fe89705a51ed68d934e3fa9e759d312a813af98e616c16a594c656b56b1e653',
    'dependentFiles' => 
    array (
      0 => '/app/app/Providers/AppServiceProvider.php',
    ),
  ),
  '/app/app/Models/MasterVendor.php' => 
  array (
    'fileHash' => '53fe8b5ad340a169685244ac0caef429c5674a5bafd8a04b4b5d3fa9da29aa2b',
    'dependentFiles' => 
    array (
      0 => '/app/app/Events/VendorRegistered.php',
      1 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
      2 => '/app/app/Filament/Public/Pages/VendorRegistrationPage.php',
      3 => '/app/app/Filament/Resources/MasterVendorResource.php',
      4 => '/app/app/Filament/Resources/MasterVendorResource/Pages/CreateMasterVendor.php',
      5 => '/app/app/Filament/Resources/MasterVendorResource/Pages/ListMasterVendors.php',
      6 => '/app/app/Http/Requests/VendorRegistrationRequest.php',
      7 => '/app/app/Jobs/ProcessVendorRegisteredSideEffects.php',
      8 => '/app/app/Providers/AppServiceProvider.php',
      9 => '/app/config/media-library.php',
    ),
  ),
  '/app/app/Models/User.php' => 
  array (
    'fileHash' => '04c021587fc7f37570fa1d66176986e4243ad9df7c23967977dcb9d3f1c014b7',
    'dependentFiles' => 
    array (
      0 => '/app/app/Filament/Pages/Auth/Login.php',
      1 => '/app/app/Filament/Pages/Auth/PasswordReset/RequestPasswordReset.php',
      2 => '/app/app/Filament/Resources/MasterVendorResource.php',
      3 => '/app/app/Filament/Resources/MasterVendorResource/Pages/CreateMasterVendor.php',
      4 => '/app/app/Filament/Resources/UserResource.php',
      5 => '/app/app/Filament/Resources/UserResource/Pages/EditUser.php',
      6 => '/app/app/Jobs/ProcessVendorRegisteredSideEffects.php',
      7 => '/app/app/Models/MasterVendor.php',
      8 => '/app/app/Providers/AppServiceProvider.php',
      9 => '/app/config/auth.php',
    ),
  ),
  '/app/app/Providers/AppServiceProvider.php' => 
  array (
    'fileHash' => 'ed2a63259bc0436f9de9acbe89cfcf6fb1c1bad13497bd716dacb2449bea904b',
    'dependentFiles' => 
    array (
      0 => '/app/app/Filament/Pages/Auth/Login.php',
      1 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
      2 => '/app/app/Models/MasterVendor.php',
      3 => '/app/app/Models/User.php',
    ),
  ),
  '/app/app/Providers/Filament/BackofficePanelProvider.php' => 
  array (
    'fileHash' => '9fddb5ab74c729efc4f60061477e57750e8c692b0f8f8d2cbe2f65722a8bac9e',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/app/Providers/Filament/PublicVendorPanelProvider.php' => 
  array (
    'fileHash' => 'bfb291b500a6ef169d2374d30dae5b59135d52caf0624cac69e33d1caa6ceba9',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/app/Providers/HorizonServiceProvider.php' => 
  array (
    'fileHash' => '177b15955e0ab13f2a5e5a6c9f8892b5d07d516e74077f909b5477a06c8326c0',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/app/Support/Filament/FilamentImageOptimizer.php' => 
  array (
    'fileHash' => '0323dfd9d0715939d2c48d36f8065d0e851a2bbf3d70ac8c401ac120bd703c44',
    'dependentFiles' => 
    array (
      0 => '/app/app/Providers/AppServiceProvider.php',
    ),
  ),
  '/app/app/Support/MediaLibrary/MasterVendorPathGenerator.php' => 
  array (
    'fileHash' => '6f56f4f81cb7793998c44d906eca628b9464f95f60a8b9b057dc5a7d5301e008',
    'dependentFiles' => 
    array (
      0 => '/app/config/media-library.php',
    ),
  ),
  '/app/config/activitylog.php' => 
  array (
    'fileHash' => '294925daf8cced0b709bd1f4324fa5f6ddbec209a29eb954fbc4d03939ca4a89',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/app.php' => 
  array (
    'fileHash' => '78dcd36b226fd7b24057cb95f567cb6e96561c2406653892d8aef6dcea8461e4',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/auth.php' => 
  array (
    'fileHash' => 'ab91e7ffa32ae6e655c7d704ff36204016427b99b2cfa8b2e2e349266c95e0bc',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/broadcasting.php' => 
  array (
    'fileHash' => 'bcda1c4b8679e698fa0d9f93e657fb46671f5069f689db070f82bf8e2e40ad04',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/cache.php' => 
  array (
    'fileHash' => 'aff5a15068835cdbbfb4ce876d34202a221933b086bf7f3f7f309d4a312a20ae',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/database.php' => 
  array (
    'fileHash' => '06759b7b36b8641e9025fe03dd728970c4cb02d5b58ff709cbb0649987b4bfc2',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/filament-activitylog.php' => 
  array (
    'fileHash' => '24b281f0560f76c74feb0e1e4fc029992ac076c25ec3a13f8dff438104293fc0',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/filament-export.php' => 
  array (
    'fileHash' => '3b630ee642d4d9e6d00198a525ce3fdf1cb912d46ce7fdadbde51009ba1012ad',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/filament-tiptap-editor.php' => 
  array (
    'fileHash' => '7f4ca08491be902d0af9b5540c6c5c9c5acec8b05594588256cd1e9cc37c801a',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/filesystems.php' => 
  array (
    'fileHash' => 'ba7060d7a23e490c3ce830656f6d24ad3ccf5b868e3293f2a12e411959dc5635',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/horizon.php' => 
  array (
    'fileHash' => '579c37dbed702dcdf8bc8d4545a786bd9175fbec774b39f63f68e28d13ffa35a',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/image-optimizer.php' => 
  array (
    'fileHash' => '02132c0cf1b3170f01783bc98a24c94c26a4d134ca28c8af03f325099c8eb245',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/logging.php' => 
  array (
    'fileHash' => 'fa88dd72ef5d42efc4c565d68c3c08f7cf8d52bd3554883477913f533fabac0d',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/mail.php' => 
  array (
    'fileHash' => 'c43ff49a31c5f32ce21eb7159f2a4b3cd2f4074eaed5838d265646dbfedd3474',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/media-library.php' => 
  array (
    'fileHash' => '0b8ba991015579c5a64ac790455824e9c4b925684f683bdc5f3f2cef94b4121f',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/octane.php' => 
  array (
    'fileHash' => '586ea49e23b837e6901f75becd1bfeb10362270f108327eac7b93c6fce9c809e',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/queue.php' => 
  array (
    'fileHash' => '6101774da7c8b79af46d0028f2b8b31a484c3f7eda10b76e5b27b6093ad364a4',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/reverb.php' => 
  array (
    'fileHash' => '95d96dc07f81e299722322c3bf7bc5952ae2f23df8121a310defb0414e468611',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/services.php' => 
  array (
    'fileHash' => '13943a3639f7f1fdaa94331187e9f3006493b6d7f6d50c58cddbf2e322089fa8',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/config/session.php' => 
  array (
    'fileHash' => '64272cfbef6f47c65bf857f1c5b1e853700c0d0278de46b86663fd83ef4aeed8',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/routes/channels.php' => 
  array (
    'fileHash' => '968b018ece2ff740bd0877b00462f7933273c11f3edc568dc7c33d890ad74210',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/routes/console.php' => 
  array (
    'fileHash' => 'a1013227832149a1cc4f2168985b365356a2df3eb2e124bc3a92749f45bd8375',
    'dependentFiles' => 
    array (
    ),
  ),
  '/app/routes/web.php' => 
  array (
    'fileHash' => '7ed093b81095ce0ee323e05a9255b1712275bf9a74193390534799d11ee2f979',
    'dependentFiles' => 
    array (
    ),
  ),
),
	'exportedNodesCallback' => static function (): array { return array (
  '/app/app/Events/VendorRegistered.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Events\\VendorRegistered',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'Illuminate\\Foundation\\Events\\Dispatchable',
        1 => 'Illuminate\\Queue\\SerializesModels',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'vendor',
          ),
           'phpDoc' => NULL,
           'type' => 'App\\Models\\MasterVendor',
           'public' => true,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'vendor',
               'type' => 'App\\Models\\MasterVendor',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Filament/Pages/Auth/Login.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Filament\\Pages\\Auth\\Login',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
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
         'namespace' => 'App\\Filament\\Pages\\Auth',
         'uses' => 
        array (
          'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
          'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
          'filament' => 'Filament\\Facades\\Filament',
          'checkbox' => 'Filament\\Forms\\Components\\Checkbox',
          'component' => 'Filament\\Forms\\Components\\Component',
          'hidden' => 'Filament\\Forms\\Components\\Hidden',
          'textinput' => 'Filament\\Forms\\Components\\TextInput',
          'form' => 'Filament\\Forms\\Form',
          'loginresponse' => 'Filament\\Http\\Responses\\Auth\\Contracts\\LoginResponse',
          'filamentuser' => 'Filament\\Models\\Contracts\\FilamentUser',
          'notification' => 'Filament\\Notifications\\Notification',
          'baselogin' => 'Filament\\Pages\\Auth\\Login',
          'authenticatable' => 'Illuminate\\Contracts\\Auth\\Authenticatable',
          'htmlable' => 'Illuminate\\Contracts\\Support\\Htmlable',
          'blade' => 'Illuminate\\Support\\Facades\\Blade',
          'crypt' => 'Illuminate\\Support\\Facades\\Crypt',
          'log' => 'Illuminate\\Support\\Facades\\Log',
          'htmlstring' => 'Illuminate\\Support\\HtmlString',
          'validationexception' => 'Illuminate\\Validation\\ValidationException',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\Pages\\Auth\\Login',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'mount',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authenticate',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?Filament\\Http\\Responses\\Auth\\Contracts\\LoginResponse',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getForms',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<int|string, string|Form>
     */',
             'namespace' => 'App\\Filament\\Pages\\Auth',
             'uses' => 
            array (
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
              'filament' => 'Filament\\Facades\\Filament',
              'checkbox' => 'Filament\\Forms\\Components\\Checkbox',
              'component' => 'Filament\\Forms\\Components\\Component',
              'hidden' => 'Filament\\Forms\\Components\\Hidden',
              'textinput' => 'Filament\\Forms\\Components\\TextInput',
              'form' => 'Filament\\Forms\\Form',
              'loginresponse' => 'Filament\\Http\\Responses\\Auth\\Contracts\\LoginResponse',
              'filamentuser' => 'Filament\\Models\\Contracts\\FilamentUser',
              'notification' => 'Filament\\Notifications\\Notification',
              'baselogin' => 'Filament\\Pages\\Auth\\Login',
              'authenticatable' => 'Illuminate\\Contracts\\Auth\\Authenticatable',
              'htmlable' => 'Illuminate\\Contracts\\Support\\Htmlable',
              'blade' => 'Illuminate\\Support\\Facades\\Blade',
              'crypt' => 'Illuminate\\Support\\Facades\\Crypt',
              'log' => 'Illuminate\\Support\\Facades\\Log',
              'htmlstring' => 'Illuminate\\Support\\HtmlString',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getEmailFormComponent',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Filament\\Forms\\Components\\Component',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getPasswordFormComponent',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Filament\\Forms\\Components\\Component',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getRememberFormComponent',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Filament\\Forms\\Components\\Component',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getAccessConsentFormComponent',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Filament\\Forms\\Components\\Component',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getCredentialsFromFormData',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */',
             'namespace' => 'App\\Filament\\Pages\\Auth',
             'uses' => 
            array (
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
              'filament' => 'Filament\\Facades\\Filament',
              'checkbox' => 'Filament\\Forms\\Components\\Checkbox',
              'component' => 'Filament\\Forms\\Components\\Component',
              'hidden' => 'Filament\\Forms\\Components\\Hidden',
              'textinput' => 'Filament\\Forms\\Components\\TextInput',
              'form' => 'Filament\\Forms\\Form',
              'loginresponse' => 'Filament\\Http\\Responses\\Auth\\Contracts\\LoginResponse',
              'filamentuser' => 'Filament\\Models\\Contracts\\FilamentUser',
              'notification' => 'Filament\\Notifications\\Notification',
              'baselogin' => 'Filament\\Pages\\Auth\\Login',
              'authenticatable' => 'Illuminate\\Contracts\\Auth\\Authenticatable',
              'htmlable' => 'Illuminate\\Contracts\\Support\\Htmlable',
              'blade' => 'Illuminate\\Support\\Facades\\Blade',
              'crypt' => 'Illuminate\\Support\\Facades\\Crypt',
              'log' => 'Illuminate\\Support\\Facades\\Log',
              'htmlstring' => 'Illuminate\\Support\\HtmlString',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'data',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        8 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'throwFailureValidationException',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'never',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        9 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'logSuccessfulLogin',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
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
             'namespace' => 'App\\Filament\\Pages\\Auth',
             'uses' => 
            array (
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
              'filament' => 'Filament\\Facades\\Filament',
              'checkbox' => 'Filament\\Forms\\Components\\Checkbox',
              'component' => 'Filament\\Forms\\Components\\Component',
              'hidden' => 'Filament\\Forms\\Components\\Hidden',
              'textinput' => 'Filament\\Forms\\Components\\TextInput',
              'form' => 'Filament\\Forms\\Form',
              'loginresponse' => 'Filament\\Http\\Responses\\Auth\\Contracts\\LoginResponse',
              'filamentuser' => 'Filament\\Models\\Contracts\\FilamentUser',
              'notification' => 'Filament\\Notifications\\Notification',
              'baselogin' => 'Filament\\Pages\\Auth\\Login',
              'authenticatable' => 'Illuminate\\Contracts\\Auth\\Authenticatable',
              'htmlable' => 'Illuminate\\Contracts\\Support\\Htmlable',
              'blade' => 'Illuminate\\Support\\Facades\\Blade',
              'crypt' => 'Illuminate\\Support\\Facades\\Crypt',
              'log' => 'Illuminate\\Support\\Facades\\Log',
              'htmlstring' => 'Illuminate\\Support\\HtmlString',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => '?Illuminate\\Contracts\\Auth\\Authenticatable',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'data',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        10 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'ensureAccountIsAllowed',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  array<string, mixed>  $data
     */',
             'namespace' => 'App\\Filament\\Pages\\Auth',
             'uses' => 
            array (
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
              'filament' => 'Filament\\Facades\\Filament',
              'checkbox' => 'Filament\\Forms\\Components\\Checkbox',
              'component' => 'Filament\\Forms\\Components\\Component',
              'hidden' => 'Filament\\Forms\\Components\\Hidden',
              'textinput' => 'Filament\\Forms\\Components\\TextInput',
              'form' => 'Filament\\Forms\\Form',
              'loginresponse' => 'Filament\\Http\\Responses\\Auth\\Contracts\\LoginResponse',
              'filamentuser' => 'Filament\\Models\\Contracts\\FilamentUser',
              'notification' => 'Filament\\Notifications\\Notification',
              'baselogin' => 'Filament\\Pages\\Auth\\Login',
              'authenticatable' => 'Illuminate\\Contracts\\Auth\\Authenticatable',
              'htmlable' => 'Illuminate\\Contracts\\Support\\Htmlable',
              'blade' => 'Illuminate\\Support\\Facades\\Blade',
              'crypt' => 'Illuminate\\Support\\Facades\\Crypt',
              'log' => 'Illuminate\\Support\\Facades\\Log',
              'htmlstring' => 'Illuminate\\Support\\HtmlString',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => '?Illuminate\\Contracts\\Auth\\Authenticatable',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'data',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        11 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getHeading',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string|Illuminate\\Contracts\\Support\\Htmlable',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Filament/Pages/Auth/PasswordReset/RequestPasswordReset.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Filament\\Pages\\Auth\\PasswordReset\\RequestPasswordReset',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\Pages\\Auth\\PasswordReset\\RequestPasswordReset',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'request',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getEmailFormComponent',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Filament\\Forms\\Components\\Component',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'resolveIdentifierIcon',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'identifier',
               'type' => 'mixed',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'resolveUserFromIdentifier',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array{user: ?User, type: \'email\'|\'username\'|\'phone\', ambiguous: bool}
     */',
             'namespace' => 'App\\Filament\\Pages\\Auth\\PasswordReset',
             'uses' => 
            array (
              'user' => 'App\\Models\\User',
              'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
              'filament' => 'Filament\\Facades\\Filament',
              'component' => 'Filament\\Forms\\Components\\Component',
              'textinput' => 'Filament\\Forms\\Components\\TextInput',
              'filamentuser' => 'Filament\\Models\\Contracts\\FilamentUser',
              'resetpasswordnotification' => 'Filament\\Notifications\\Auth\\ResetPassword',
              'notification' => 'Filament\\Notifications\\Notification',
              'baserequestpasswordreset' => 'Filament\\Pages\\Auth\\PasswordReset\\RequestPasswordReset',
              'passwordresetlinksent' => 'Illuminate\\Auth\\Events\\PasswordResetLinkSent',
              'canresetpassword' => 'Illuminate\\Contracts\\Auth\\CanResetPassword',
              'collection' => 'Illuminate\\Support\\Collection',
              'log' => 'Illuminate\\Support\\Facades\\Log',
              'password' => 'Illuminate\\Support\\Facades\\Password',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'identifier',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'detectIdentifierType',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return \'email\'|\'username\'|\'phone\'
     */',
             'namespace' => 'App\\Filament\\Pages\\Auth\\PasswordReset',
             'uses' => 
            array (
              'user' => 'App\\Models\\User',
              'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
              'filament' => 'Filament\\Facades\\Filament',
              'component' => 'Filament\\Forms\\Components\\Component',
              'textinput' => 'Filament\\Forms\\Components\\TextInput',
              'filamentuser' => 'Filament\\Models\\Contracts\\FilamentUser',
              'resetpasswordnotification' => 'Filament\\Notifications\\Auth\\ResetPassword',
              'notification' => 'Filament\\Notifications\\Notification',
              'baserequestpasswordreset' => 'Filament\\Pages\\Auth\\PasswordReset\\RequestPasswordReset',
              'passwordresetlinksent' => 'Illuminate\\Auth\\Events\\PasswordResetLinkSent',
              'canresetpassword' => 'Illuminate\\Contracts\\Auth\\CanResetPassword',
              'collection' => 'Illuminate\\Support\\Collection',
              'log' => 'Illuminate\\Support\\Facades\\Log',
              'password' => 'Illuminate\\Support\\Facades\\Password',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'identifier',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizePhoneIdentifier',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'identifier',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'buildPhoneCandidates',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return list<string>
     */',
             'namespace' => 'App\\Filament\\Pages\\Auth\\PasswordReset',
             'uses' => 
            array (
              'user' => 'App\\Models\\User',
              'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
              'filament' => 'Filament\\Facades\\Filament',
              'component' => 'Filament\\Forms\\Components\\Component',
              'textinput' => 'Filament\\Forms\\Components\\TextInput',
              'filamentuser' => 'Filament\\Models\\Contracts\\FilamentUser',
              'resetpasswordnotification' => 'Filament\\Notifications\\Auth\\ResetPassword',
              'notification' => 'Filament\\Notifications\\Notification',
              'baserequestpasswordreset' => 'Filament\\Pages\\Auth\\PasswordReset\\RequestPasswordReset',
              'passwordresetlinksent' => 'Illuminate\\Auth\\Events\\PasswordResetLinkSent',
              'canresetpassword' => 'Illuminate\\Contracts\\Auth\\CanResetPassword',
              'collection' => 'Illuminate\\Support\\Collection',
              'log' => 'Illuminate\\Support\\Facades\\Log',
              'password' => 'Illuminate\\Support\\Facades\\Password',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'rawPhone',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'normalizedPhone',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'selectBestPhoneMatch',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  Collection<int, User>  $matches
     * @return array{0: ?User, 1: bool}
     */',
             'namespace' => 'App\\Filament\\Pages\\Auth\\PasswordReset',
             'uses' => 
            array (
              'user' => 'App\\Models\\User',
              'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
              'filament' => 'Filament\\Facades\\Filament',
              'component' => 'Filament\\Forms\\Components\\Component',
              'textinput' => 'Filament\\Forms\\Components\\TextInput',
              'filamentuser' => 'Filament\\Models\\Contracts\\FilamentUser',
              'resetpasswordnotification' => 'Filament\\Notifications\\Auth\\ResetPassword',
              'notification' => 'Filament\\Notifications\\Notification',
              'baserequestpasswordreset' => 'Filament\\Pages\\Auth\\PasswordReset\\RequestPasswordReset',
              'passwordresetlinksent' => 'Illuminate\\Auth\\Events\\PasswordResetLinkSent',
              'canresetpassword' => 'Illuminate\\Contracts\\Auth\\CanResetPassword',
              'collection' => 'Illuminate\\Support\\Collection',
              'log' => 'Illuminate\\Support\\Facades\\Log',
              'password' => 'Illuminate\\Support\\Facades\\Password',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'matches',
               'type' => 'Illuminate\\Support\\Collection',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'normalizedPhone',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        8 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'calculatePhoneMatchScore',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'int',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'normalizedPhone',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        9 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'sendResetLinkToUser',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'identifierType',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        10 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'buildSentNotification',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?Filament\\Notifications\\Notification',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'identifierType',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'ambiguous',
               'type' => 'bool',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'matchedUser',
               'type' => '?App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        11 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'isSmsOtpSupported',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        12 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'canOfferSmsOtp',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        13 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'isPhoneVerified',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\Pages\\Page',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
        1 => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
        2 => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'view',
          ),
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/** @var view-string */',
             'namespace' => 'App\\Filament\\Public\\Pages',
             'uses' => 
            array (
              'vendorregistered' => 'App\\Events\\VendorRegistered',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'vendorregistrationrequest' => 'App\\Http\\Requests\\VendorRegistrationRequest',
              'mastervendor' => 'App\\Models\\MasterVendor',
              'pdfviewfit' => 'Asmit\\FilamentUpload\\Enums\\PdfViewFit',
              'advancedfileupload' => 'Asmit\\FilamentUpload\\Forms\\Components\\AdvancedFileUpload',
              'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
              'withratelimiting' => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
              'wizardaction' => 'Filament\\Forms\\Components\\Actions\\Action',
              'checkbox' => 'Filament\\Forms\\Components\\Checkbox',
              'datepicker' => 'Filament\\Forms\\Components\\DatePicker',
              'fileupload' => 'Filament\\Forms\\Components\\FileUpload',
              'placeholder' => 'Filament\\Forms\\Components\\Placeholder',
              'repeater' => 'Filament\\Forms\\Components\\Repeater',
              'section' => 'Filament\\Forms\\Components\\Section',
              'textarea' => 'Filament\\Forms\\Components\\Textarea',
              'select' => 'Filament\\Forms\\Components\\Select',
              'textinput' => 'Filament\\Forms\\Components\\TextInput',
              'wizard' => 'Filament\\Forms\\Components\\Wizard',
              'step' => 'Filament\\Forms\\Components\\Wizard\\Step',
              'form' => 'Filament\\Forms\\Form',
              'get' => 'Filament\\Forms\\Get',
              'notification' => 'Filament\\Notifications\\Notification',
              'canusedatabasetransactions' => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
              'interactswithformactions' => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
              'page' => 'Filament\\Pages\\Page',
              'alignment' => 'Filament\\Support\\Enums\\Alignment',
              'iconposition' => 'Filament\\Support\\Enums\\IconPosition',
              'blade' => 'Illuminate\\Support\\Facades\\Blade',
              'http' => 'Illuminate\\Support\\Facades\\Http',
              'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
              'filament' => 'Filament\\Facades\\Filament',
              'validator' => 'Illuminate\\Support\\Facades\\Validator',
              'htmlstring' => 'Illuminate\\Support\\HtmlString',
              'str' => 'Illuminate\\Support\\Str',
              'rule' => 'Illuminate\\Validation\\Rule',
              'throwable' => 'Throwable',
              'temporaryuploadedfile' => 'Livewire\\Features\\SupportFileUploads\\TemporaryUploadedFile',
            ),
             'constUses' => 
            array (
            ),
          )),
           'type' => 'string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'layout',
          ),
           'phpDoc' => NULL,
           'type' => 'string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'shouldRegisterNavigation',
          ),
           'phpDoc' => NULL,
           'type' => 'bool',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'maxContentWidth',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'data',
          ),
           'phpDoc' => NULL,
           'type' => '?array',
           'public' => true,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'formLoadedAt',
          ),
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/** Unix timestamp when the form page was first loaded — used for bot timing detection. */',
             'namespace' => 'App\\Filament\\Public\\Pages',
             'uses' => 
            array (
              'vendorregistered' => 'App\\Events\\VendorRegistered',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'vendorregistrationrequest' => 'App\\Http\\Requests\\VendorRegistrationRequest',
              'mastervendor' => 'App\\Models\\MasterVendor',
              'pdfviewfit' => 'Asmit\\FilamentUpload\\Enums\\PdfViewFit',
              'advancedfileupload' => 'Asmit\\FilamentUpload\\Forms\\Components\\AdvancedFileUpload',
              'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
              'withratelimiting' => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
              'wizardaction' => 'Filament\\Forms\\Components\\Actions\\Action',
              'checkbox' => 'Filament\\Forms\\Components\\Checkbox',
              'datepicker' => 'Filament\\Forms\\Components\\DatePicker',
              'fileupload' => 'Filament\\Forms\\Components\\FileUpload',
              'placeholder' => 'Filament\\Forms\\Components\\Placeholder',
              'repeater' => 'Filament\\Forms\\Components\\Repeater',
              'section' => 'Filament\\Forms\\Components\\Section',
              'textarea' => 'Filament\\Forms\\Components\\Textarea',
              'select' => 'Filament\\Forms\\Components\\Select',
              'textinput' => 'Filament\\Forms\\Components\\TextInput',
              'wizard' => 'Filament\\Forms\\Components\\Wizard',
              'step' => 'Filament\\Forms\\Components\\Wizard\\Step',
              'form' => 'Filament\\Forms\\Form',
              'get' => 'Filament\\Forms\\Get',
              'notification' => 'Filament\\Notifications\\Notification',
              'canusedatabasetransactions' => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
              'interactswithformactions' => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
              'page' => 'Filament\\Pages\\Page',
              'alignment' => 'Filament\\Support\\Enums\\Alignment',
              'iconposition' => 'Filament\\Support\\Enums\\IconPosition',
              'blade' => 'Illuminate\\Support\\Facades\\Blade',
              'http' => 'Illuminate\\Support\\Facades\\Http',
              'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
              'filament' => 'Filament\\Facades\\Filament',
              'validator' => 'Illuminate\\Support\\Facades\\Validator',
              'htmlstring' => 'Illuminate\\Support\\HtmlString',
              'str' => 'Illuminate\\Support\\Str',
              'rule' => 'Illuminate\\Validation\\Rule',
              'throwable' => 'Throwable',
              'temporaryuploadedfile' => 'Livewire\\Features\\SupportFileUploads\\TemporaryUploadedFile',
            ),
             'constUses' => 
            array (
            ),
          )),
           'type' => 'int',
           'public' => true,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'mount',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'register',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        8 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getSlug',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        9 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getTitle',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        10 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getHeading',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        11 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getSubheading',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        12 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'hasLogo',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        13 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'form',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Filament\\Forms\\Form',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'form',
               'type' => 'Filament\\Forms\\Form',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        14 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'prepareVendorPayload',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */',
             'namespace' => 'App\\Filament\\Public\\Pages',
             'uses' => 
            array (
              'vendorregistered' => 'App\\Events\\VendorRegistered',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'vendorregistrationrequest' => 'App\\Http\\Requests\\VendorRegistrationRequest',
              'mastervendor' => 'App\\Models\\MasterVendor',
              'pdfviewfit' => 'Asmit\\FilamentUpload\\Enums\\PdfViewFit',
              'advancedfileupload' => 'Asmit\\FilamentUpload\\Forms\\Components\\AdvancedFileUpload',
              'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
              'withratelimiting' => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
              'wizardaction' => 'Filament\\Forms\\Components\\Actions\\Action',
              'checkbox' => 'Filament\\Forms\\Components\\Checkbox',
              'datepicker' => 'Filament\\Forms\\Components\\DatePicker',
              'fileupload' => 'Filament\\Forms\\Components\\FileUpload',
              'placeholder' => 'Filament\\Forms\\Components\\Placeholder',
              'repeater' => 'Filament\\Forms\\Components\\Repeater',
              'section' => 'Filament\\Forms\\Components\\Section',
              'textarea' => 'Filament\\Forms\\Components\\Textarea',
              'select' => 'Filament\\Forms\\Components\\Select',
              'textinput' => 'Filament\\Forms\\Components\\TextInput',
              'wizard' => 'Filament\\Forms\\Components\\Wizard',
              'step' => 'Filament\\Forms\\Components\\Wizard\\Step',
              'form' => 'Filament\\Forms\\Form',
              'get' => 'Filament\\Forms\\Get',
              'notification' => 'Filament\\Notifications\\Notification',
              'canusedatabasetransactions' => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
              'interactswithformactions' => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
              'page' => 'Filament\\Pages\\Page',
              'alignment' => 'Filament\\Support\\Enums\\Alignment',
              'iconposition' => 'Filament\\Support\\Enums\\IconPosition',
              'blade' => 'Illuminate\\Support\\Facades\\Blade',
              'http' => 'Illuminate\\Support\\Facades\\Http',
              'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
              'filament' => 'Filament\\Facades\\Filament',
              'validator' => 'Illuminate\\Support\\Facades\\Validator',
              'htmlstring' => 'Illuminate\\Support\\HtmlString',
              'str' => 'Illuminate\\Support\\Str',
              'rule' => 'Illuminate\\Validation\\Rule',
              'throwable' => 'Throwable',
              'temporaryuploadedfile' => 'Livewire\\Features\\SupportFileUploads\\TemporaryUploadedFile',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'data',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Filament/Public/Pages/VendorRegistrationSuccessPage.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Filament\\Public\\Pages\\VendorRegistrationSuccessPage',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\Pages\\Page',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'view',
          ),
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/** @var view-string */',
             'namespace' => 'App\\Filament\\Public\\Pages',
             'uses' => 
            array (
              'action' => 'Filament\\Actions\\Action',
              'placeholder' => 'Filament\\Forms\\Components\\Placeholder',
              'section' => 'Filament\\Forms\\Components\\Section',
              'form' => 'Filament\\Forms\\Form',
              'interactswithformactions' => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
              'page' => 'Filament\\Pages\\Page',
              'htmlable' => 'Illuminate\\Contracts\\Support\\Htmlable',
              'htmlstring' => 'Illuminate\\Support\\HtmlString',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'type' => 'string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'layout',
          ),
           'phpDoc' => NULL,
           'type' => 'string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'shouldRegisterNavigation',
          ),
           'phpDoc' => NULL,
           'type' => 'bool',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'slug',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'maxContentWidth',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'data',
          ),
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/** @var array<string, mixed> */',
             'namespace' => 'App\\Filament\\Public\\Pages',
             'uses' => 
            array (
              'action' => 'Filament\\Actions\\Action',
              'placeholder' => 'Filament\\Forms\\Components\\Placeholder',
              'section' => 'Filament\\Forms\\Components\\Section',
              'form' => 'Filament\\Forms\\Form',
              'interactswithformactions' => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
              'page' => 'Filament\\Pages\\Page',
              'htmlable' => 'Illuminate\\Contracts\\Support\\Htmlable',
              'htmlstring' => 'Illuminate\\Support\\HtmlString',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'type' => 'array',
           'public' => true,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'code',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => true,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'mount',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'code',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        8 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'register',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        9 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'form',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Filament\\Forms\\Form',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'form',
               'type' => 'Filament\\Forms\\Form',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        10 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getFormActions',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<Action>
     */',
             'namespace' => 'App\\Filament\\Public\\Pages',
             'uses' => 
            array (
              'action' => 'Filament\\Actions\\Action',
              'placeholder' => 'Filament\\Forms\\Components\\Placeholder',
              'section' => 'Filament\\Forms\\Components\\Section',
              'form' => 'Filament\\Forms\\Form',
              'interactswithformactions' => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
              'page' => 'Filament\\Pages\\Page',
              'htmlable' => 'Illuminate\\Contracts\\Support\\Htmlable',
              'htmlstring' => 'Illuminate\\Support\\HtmlString',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        11 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'hasFullWidthFormActions',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        12 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'hasLogo',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        13 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getTitle',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string|Illuminate\\Contracts\\Support\\Htmlable',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        14 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getHeading',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string|Illuminate\\Contracts\\Support\\Htmlable',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        15 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getSubheading',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string|Illuminate\\Contracts\\Support\\Htmlable|null',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Filament/Resources/MasterVendorResource.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Filament\\Resources\\MasterVendorResource',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * Filament resource responsible for enterprise vendor lifecycle management.
 *
 * This class intentionally centralizes table/form orchestration while
 * domain-specific data normalization remains in the model/request layers.
 */',
         'namespace' => 'App\\Filament\\Resources',
         'uses' => 
        array (
          'filamentexportbulkaction' => 'AlperenErsoy\\FilamentExport\\Actions\\FilamentExportBulkAction',
          'filamentexportheaderaction' => 'AlperenErsoy\\FilamentExport\\Actions\\FilamentExportHeaderAction',
          'pages' => 'App\\Filament\\Resources\\MasterVendorResource\\Pages',
          'mastervendor' => 'App\\Models\\MasterVendor',
          'user' => 'App\\Models\\User',
          'pdfviewfit' => 'Asmit\\FilamentUpload\\Enums\\PdfViewFit',
          'advancedfileupload' => 'Asmit\\FilamentUpload\\Forms\\Components\\AdvancedFileUpload',
          'badgeablecolumn' => 'Awcodes\\FilamentBadgeableColumn\\Components\\BadgeableColumn',
          'datepicker' => 'Filament\\Forms\\Components\\DatePicker',
          'repeater' => 'Filament\\Forms\\Components\\Repeater',
          'section' => 'Filament\\Forms\\Components\\Section',
          'select' => 'Filament\\Forms\\Components\\Select',
          'tabs' => 'Filament\\Forms\\Components\\Tabs',
          'tab' => 'Filament\\Forms\\Components\\Tabs\\Tab',
          'textinput' => 'Filament\\Forms\\Components\\TextInput',
          'form' => 'Filament\\Forms\\Form',
          'get' => 'Filament\\Forms\\Get',
          'set' => 'Filament\\Forms\\Set',
          'notification' => 'Filament\\Notifications\\Notification',
          'resource' => 'Filament\\Resources\\Resource',
          'alignment' => 'Filament\\Support\\Enums\\Alignment',
          'fontweight' => 'Filament\\Support\\Enums\\FontWeight',
          'tables' => 'Filament\\Tables',
          'textcolumn' => 'Filament\\Tables\\Columns\\TextColumn',
          'recordcheckboxposition' => 'Filament\\Tables\\Enums\\RecordCheckboxPosition',
          'selectfilter' => 'Filament\\Tables\\Filters\\SelectFilter',
          'table' => 'Filament\\Tables\\Table',
          'tiptapeditor' => 'FilamentTiptapEditor\\TiptapEditor',
          'builder' => 'Illuminate\\Database\\Eloquent\\Builder',
          'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'softdeletingscope' => 'Illuminate\\Database\\Eloquent\\SoftDeletingScope',
          'filesystemadapter' => 'Illuminate\\Filesystem\\FilesystemAdapter',
          'auth' => 'Illuminate\\Support\\Facades\\Auth',
          'storage' => 'Illuminate\\Support\\Facades\\Storage',
          'str' => 'Illuminate\\Support\\Str',
          'temporaryuploadedfile' => 'Livewire\\Features\\SupportFileUploads\\TemporaryUploadedFile',
          'activitylogtimelinetableaction' => 'Rmsramos\\Activitylog\\Actions\\ActivityLogTimelineTableAction',
          'activitylogrelationmanager' => 'Rmsramos\\Activitylog\\RelationManagers\\ActivitylogRelationManager',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\Resources\\Resource',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'model',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'navigationIcon',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'navigationGroup',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'navigationSort',
          ),
           'phpDoc' => NULL,
           'type' => '?int',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'recordTitleAttribute',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'form',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'Filament\\Forms\\Form',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'form',
               'type' => 'Filament\\Forms\\Form',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'table',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'Filament\\Tables\\Table',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'table',
               'type' => 'Filament\\Tables\\Table',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getRelations',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        8 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getPages',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        9 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getGloballySearchableAttributes',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        10 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getEloquentQuery',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Builder',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        11 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'entityTypeOptions',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Filament\\Resources',
             'uses' => 
            array (
              'filamentexportbulkaction' => 'AlperenErsoy\\FilamentExport\\Actions\\FilamentExportBulkAction',
              'filamentexportheaderaction' => 'AlperenErsoy\\FilamentExport\\Actions\\FilamentExportHeaderAction',
              'pages' => 'App\\Filament\\Resources\\MasterVendorResource\\Pages',
              'mastervendor' => 'App\\Models\\MasterVendor',
              'user' => 'App\\Models\\User',
              'pdfviewfit' => 'Asmit\\FilamentUpload\\Enums\\PdfViewFit',
              'advancedfileupload' => 'Asmit\\FilamentUpload\\Forms\\Components\\AdvancedFileUpload',
              'badgeablecolumn' => 'Awcodes\\FilamentBadgeableColumn\\Components\\BadgeableColumn',
              'datepicker' => 'Filament\\Forms\\Components\\DatePicker',
              'repeater' => 'Filament\\Forms\\Components\\Repeater',
              'section' => 'Filament\\Forms\\Components\\Section',
              'select' => 'Filament\\Forms\\Components\\Select',
              'tabs' => 'Filament\\Forms\\Components\\Tabs',
              'tab' => 'Filament\\Forms\\Components\\Tabs\\Tab',
              'textinput' => 'Filament\\Forms\\Components\\TextInput',
              'form' => 'Filament\\Forms\\Form',
              'get' => 'Filament\\Forms\\Get',
              'set' => 'Filament\\Forms\\Set',
              'notification' => 'Filament\\Notifications\\Notification',
              'resource' => 'Filament\\Resources\\Resource',
              'alignment' => 'Filament\\Support\\Enums\\Alignment',
              'fontweight' => 'Filament\\Support\\Enums\\FontWeight',
              'tables' => 'Filament\\Tables',
              'textcolumn' => 'Filament\\Tables\\Columns\\TextColumn',
              'recordcheckboxposition' => 'Filament\\Tables\\Enums\\RecordCheckboxPosition',
              'selectfilter' => 'Filament\\Tables\\Filters\\SelectFilter',
              'table' => 'Filament\\Tables\\Table',
              'tiptapeditor' => 'FilamentTiptapEditor\\TiptapEditor',
              'builder' => 'Illuminate\\Database\\Eloquent\\Builder',
              'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
              'softdeletingscope' => 'Illuminate\\Database\\Eloquent\\SoftDeletingScope',
              'filesystemadapter' => 'Illuminate\\Filesystem\\FilesystemAdapter',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'temporaryuploadedfile' => 'Livewire\\Features\\SupportFileUploads\\TemporaryUploadedFile',
              'activitylogtimelinetableaction' => 'Rmsramos\\Activitylog\\Actions\\ActivityLogTimelineTableAction',
              'activitylogrelationmanager' => 'Rmsramos\\Activitylog\\RelationManagers\\ActivitylogRelationManager',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Filament/Resources/MasterVendorResource/Pages/CreateMasterVendor.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Filament\\Resources\\MasterVendorResource\\Pages\\CreateMasterVendor',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\Resources\\Pages\\CreateRecord',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'resource',
          ),
           'phpDoc' => NULL,
           'type' => 'string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'mutateFormDataBeforeCreate',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'data',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getRedirectUrl',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getCreatedNotificationTitle',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Filament/Resources/MasterVendorResource/Pages/EditMasterVendor.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Filament\\Resources\\MasterVendorResource\\Pages\\EditMasterVendor',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\Resources\\Pages\\EditRecord',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'resource',
          ),
           'phpDoc' => NULL,
           'type' => 'string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getHeaderActions',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getRedirectUrl',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getSavedNotificationTitle',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Filament/Resources/MasterVendorResource/Pages/ListMasterVendors.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Filament\\Resources\\MasterVendorResource\\Pages\\ListMasterVendors',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\Resources\\Pages\\ListRecords',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'resource',
          ),
           'phpDoc' => NULL,
           'type' => 'string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getHeaderActions',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Filament/Resources/MasterVendorResource/Pages/ViewMasterVendor.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Filament\\Resources\\MasterVendorResource\\Pages\\ViewMasterVendor',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\Resources\\Pages\\ViewRecord',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'resource',
          ),
           'phpDoc' => NULL,
           'type' => 'string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getHeaderActions',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Filament/Resources/UserResource.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Filament\\Resources\\UserResource',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\Resources\\Resource',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'model',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'navigationIcon',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'navigationGroup',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'navigationSort',
          ),
           'phpDoc' => NULL,
           'type' => '?int',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'recordTitleAttribute',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'form',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'Filament\\Forms\\Form',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'form',
               'type' => 'Filament\\Forms\\Form',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'table',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'Filament\\Tables\\Table',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'table',
               'type' => 'Filament\\Tables\\Table',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getRelations',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        8 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getPages',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        9 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getGloballySearchableAttributes',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Filament/Resources/UserResource/Pages/CreateUser.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Filament\\Resources\\UserResource\\Pages\\CreateUser',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\Resources\\Pages\\CreateRecord',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'resource',
          ),
           'phpDoc' => NULL,
           'type' => 'string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getRedirectUrl',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getCreatedNotificationTitle',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Filament/Resources/UserResource/Pages/EditUser.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Filament\\Resources\\UserResource\\Pages\\EditUser',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\Resources\\Pages\\EditRecord',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'resource',
          ),
           'phpDoc' => NULL,
           'type' => 'string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'avatarBeforeSave',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getHeaderActions',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'mutateFormDataBeforeSave',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'data',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'afterSave',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getRedirectUrl',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getSavedNotificationTitle',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'isBuiltInAvatarPath',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'path',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Filament/Resources/UserResource/Pages/ListUsers.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Filament\\Resources\\UserResource\\Pages\\ListUsers',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\Resources\\Pages\\ListRecords',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'resource',
          ),
           'phpDoc' => NULL,
           'type' => 'string',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getHeaderActions',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Http/Controllers/Controller.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Controller',
       'phpDoc' => NULL,
       'abstract' => true,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Http/Requests/VendorRegistrationRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\VendorRegistrationRequest',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * Centralized request validation and sanitization for public vendor registration.
 */',
         'namespace' => 'App\\Http\\Requests',
         'uses' => 
        array (
          'mastervendor' => 'App\\Models\\MasterVendor',
          'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
          'arr' => 'Illuminate\\Support\\Arr',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'messages',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'sanitize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'data',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Jobs/ProcessVendorRegisteredSideEffects.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Jobs\\ProcessVendorRegisteredSideEffects',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
        0 => 'Illuminate\\Contracts\\Queue\\ShouldQueue',
      ),
       'usedTraits' => 
      array (
        0 => 'Illuminate\\Foundation\\Bus\\Dispatchable',
        1 => 'Illuminate\\Queue\\InteractsWithQueue',
        2 => 'Illuminate\\Bus\\Queueable',
        3 => 'Illuminate\\Queue\\SerializesModels',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'tries',
          ),
           'phpDoc' => NULL,
           'type' => 'int',
           'public' => true,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'backoff',
          ),
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @var list<int>
     */',
             'namespace' => 'App\\Jobs',
             'uses' => 
            array (
              'mastervendor' => 'App\\Models\\MasterVendor',
              'user' => 'App\\Models\\User',
              'filamentnotification' => 'Filament\\Notifications\\Notification',
              'queueable' => 'Illuminate\\Bus\\Queueable',
              'shouldqueue' => 'Illuminate\\Contracts\\Queue\\ShouldQueue',
              'dispatchable' => 'Illuminate\\Foundation\\Bus\\Dispatchable',
              'interactswithqueue' => 'Illuminate\\Queue\\InteractsWithQueue',
              'serializesmodels' => 'Illuminate\\Queue\\SerializesModels',
              'log' => 'Illuminate\\Support\\Facades\\Log',
              'mail' => 'Illuminate\\Support\\Facades\\Mail',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'type' => 'array',
           'public' => true,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'vendorId',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Models/MasterVendor.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\MasterVendor',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * Aggregate root for vendor master data.
 *
 * The model contains normalization and option-mapping helpers used by
 * Filament resources, request validation, and import/export flows.
 *
 * @property string|null $code
 */',
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'db' => 'Illuminate\\Support\\Facades\\DB',
          'schema' => 'Illuminate\\Support\\Facades\\Schema',
          'storage' => 'Illuminate\\Support\\Facades\\Storage',
          'str' => 'Illuminate\\Support\\Str',
          'invalidargumentexception' => 'InvalidArgumentException',
          'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
          'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
          'logoptions' => 'Spatie\\Activitylog\\LogOptions',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
          'throwable' => 'Throwable',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
        1 => 'Spatie\\Activitylog\\Traits\\LogsActivity',
        2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedClassConstantsNode::__set_state(array(
           'constants' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedClassConstantNode::__set_state(array(
               'name' => 'VENDOR_CODE_COMPANY_PREFIX',
               'value' => '\'SGI\'',
               'attributes' => 
              array (
              ),
            )),
          ),
           'public' => true,
           'private' => false,
           'final' => false,
           'phpDoc' => NULL,
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedClassConstantsNode::__set_state(array(
           'constants' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedClassConstantNode::__set_state(array(
               'name' => 'VENDOR_CODE_PREFIX',
               'value' => '\'VND\'',
               'attributes' => 
              array (
              ),
            )),
          ),
           'public' => true,
           'private' => false,
           'final' => false,
           'phpDoc' => NULL,
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'enumOptionsCache',
          ),
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @var array<string, array<string, string>>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'type' => 'array',
           'public' => false,
           'private' => false,
           'static' => true,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedClassConstantsNode::__set_state(array(
           'constants' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedClassConstantNode::__set_state(array(
               'name' => 'COMPANY_STATUS_OPTIONS',
               'value' => '[\'non_pkp\' => \'NON PKP\', \'lainnya\' => \'LAINNYA\']',
               'attributes' => 
              array (
              ),
            )),
          ),
           'public' => true,
           'private' => false,
           'final' => false,
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @var array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedClassConstantsNode::__set_state(array(
           'constants' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedClassConstantNode::__set_state(array(
               'name' => 'INCOME_TAX_STATUS_OPTIONS',
               'value' => '[\'pph_23_2_jasa\' => \'PPH 23 2% JASA\', \'lainnya\' => \'LAINNYA\']',
               'attributes' => 
              array (
              ),
            )),
          ),
           'public' => true,
           'private' => false,
           'final' => false,
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @var array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedClassConstantsNode::__set_state(array(
           'constants' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedClassConstantNode::__set_state(array(
               'name' => 'VENDOR_STATUS_OPTIONS',
               'value' => '[\'pending\' => \'Pending\', \'active\' => \'Active\', \'inactive\' => \'Inactive\', \'hold\' => \'Hold\']',
               'attributes' => 
              array (
              ),
            )),
          ),
           'public' => true,
           'private' => false,
           'final' => false,
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @var array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @var list<string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        8 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'code',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        9 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'phone',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        10 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'bankAccountHolder',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        11 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'npwpFilePath',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        12 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'legalDocumentFiles',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        13 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'additionalDocuments',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        14 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'serviceTypes',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        15 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'workAreas',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        16 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'monitoringMethods',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        17 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'supportCustomers',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        18 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'fleetDetails',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        19 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'picDetails',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        20 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'booted',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        21 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'companyStatusOptions',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        22 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'incomeTaxStatusOptions',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        23 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'vendorStatusOptions',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        24 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'bankNameOptions',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        25 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'companyStatusLabel',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        26 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'incomeTaxStatusLabel',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        27 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'vendorStatusLabel',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        28 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'bankNameLabel',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        29 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'generateNextCode',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        30 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'nextVendorCodePrefix',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        31 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'composeVendorCodeFromSuffix',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'suffix',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        32 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizeVendorCodeSuffix',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'suffix',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        33 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizeVendorCodeForStorage',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        34 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizeDigitsOnly',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => 'mixed',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        35 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'decodeJsonInput',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'mixed',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => 'mixed',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        36 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizeStoragePathArray',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => 'mixed',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        37 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizeStringArray',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => 'mixed',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        38 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizeFleetDetails',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => 'mixed',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        39 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizePicDetails',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => 'mixed',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        40 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizePicSourceEntries',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  list<mixed>  $sources
     * @return array<int, array{name?: string, phone?: string, email?: string}>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'sources',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        41 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizeSinglePicEntry',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array{name?: string, phone?: string, email?: string}|null
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => 'mixed',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        42 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizePicListEntries',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<int, array{name?: string, phone?: string, email?: string}>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => 'mixed',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        43 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'nextVendorCodeSequence',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'int',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        44 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizeCompanyPhone',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        45 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizePicPhone',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        46 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'formatPersonName',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        47 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'formatCompanyPhone',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        48 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'formatPicPhone',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        49 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'isValidPicPhone',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        50 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizeStoragePath',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => 'mixed',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        51 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'isPdfStoragePath',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'path',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        52 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'enumOptionsFromDatabase',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  array<string, string>  $fallback
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'column',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'fallback',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        53 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'inferEnumLabel',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        54 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'humanizeStatusValue',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        55 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'uppercaseOptionLabels',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  array<string, string>  $options
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'schema' => 'Illuminate\\Support\\Facades\\Schema',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'invalidargumentexception' => 'InvalidArgumentException',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'options',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        56 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getActivitylogOptions',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Spatie\\Activitylog\\LogOptions',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        57 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'tapActivity',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'activity',
               'type' => 'Spatie\\Activitylog\\Models\\Activity',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'eventName',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Models/User.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\User',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Auth\\User',
       'implements' => 
      array (
        0 => 'Filament\\Models\\Contracts\\HasAvatar',
      ),
       'usedTraits' => 
      array (
        0 => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
        2 => 'Spatie\\Activitylog\\Traits\\LogsActivity',
        3 => 'Illuminate\\Notifications\\Notifiable',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'avatarPathPendingDelete',
          ),
           'phpDoc' => NULL,
           'type' => '?string',
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'userfactory' => 'Database\\Factories\\UserFactory',
              'hasavatar' => 'Filament\\Models\\Contracts\\HasAvatar',
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
              'notifiable' => 'Illuminate\\Notifications\\Notifiable',
              'hash' => 'Illuminate\\Support\\Facades\\Hash',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'hidden',
          ),
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'userfactory' => 'Database\\Factories\\UserFactory',
              'hasavatar' => 'Filament\\Models\\Contracts\\HasAvatar',
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
              'notifiable' => 'Illuminate\\Notifications\\Notifiable',
              'hash' => 'Illuminate\\Support\\Facades\\Hash',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'userfactory' => 'Database\\Factories\\UserFactory',
              'hasavatar' => 'Filament\\Models\\Contracts\\HasAvatar',
              'attribute' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
              'notifiable' => 'Illuminate\\Notifications\\Notifiable',
              'hash' => 'Illuminate\\Support\\Facades\\Hash',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'str' => 'Illuminate\\Support\\Str',
              'appserviceprovider' => 'App\\Providers\\AppServiceProvider',
              'hascustomactivityresource' => 'Rmsramos\\Activitylog\\Traits\\HasCustomActivityResource',
              'logoptions' => 'Spatie\\Activitylog\\LogOptions',
              'activity' => 'Spatie\\Activitylog\\Models\\Activity',
              'logsactivity' => 'Spatie\\Activitylog\\Traits\\LogsActivity',
              'throwable' => 'Throwable',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'password',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'avatar',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'phoneNumber',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Casts\\Attribute',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'booted',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        8 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getFilamentAvatarUrl',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        9 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getAvatarUrlAttribute',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        10 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'resolveAvatarUrl',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        11 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'defaultAvatarPath',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        12 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'isBuiltInAvatarPath',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'path',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        13 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizeAvatarStoragePath',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'path',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        14 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalizePathPrefix',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'path',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        15 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'deleteAvatarFileSilently',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'path',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        16 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'publicStorageUrl',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'path',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        17 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'generateUniqueUsername',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'source',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        18 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getActivitylogOptions',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Spatie\\Activitylog\\LogOptions',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        19 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'tapActivity',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'activity',
               'type' => 'Spatie\\Activitylog\\Models\\Activity',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'eventName',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Providers/AppServiceProvider.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Providers\\AppServiceProvider',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Support\\ServiceProvider',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'register',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Register any application services.
     */',
             'namespace' => 'App\\Providers',
             'uses' => 
            array (
              'vendorregistered' => 'App\\Events\\VendorRegistered',
              'processvendorregisteredsideeffects' => 'App\\Jobs\\ProcessVendorRegisteredSideEffects',
              'filamentimageoptimizer' => 'App\\Support\\Filament\\FilamentImageOptimizer',
              'failed' => 'Illuminate\\Auth\\Events\\Failed',
              'logout' => 'Illuminate\\Auth\\Events\\Logout',
              'request' => 'Illuminate\\Http\\Request',
              'limit' => 'Illuminate\\Cache\\RateLimiting\\Limit',
              'event' => 'Illuminate\\Support\\Facades\\Event',
              'log' => 'Illuminate\\Support\\Facades\\Log',
              'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
              'serviceprovider' => 'Illuminate\\Support\\ServiceProvider',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'boot',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Bootstrap any application services.
     */',
             'namespace' => 'App\\Providers',
             'uses' => 
            array (
              'vendorregistered' => 'App\\Events\\VendorRegistered',
              'processvendorregisteredsideeffects' => 'App\\Jobs\\ProcessVendorRegisteredSideEffects',
              'filamentimageoptimizer' => 'App\\Support\\Filament\\FilamentImageOptimizer',
              'failed' => 'Illuminate\\Auth\\Events\\Failed',
              'logout' => 'Illuminate\\Auth\\Events\\Logout',
              'request' => 'Illuminate\\Http\\Request',
              'limit' => 'Illuminate\\Cache\\RateLimiting\\Limit',
              'event' => 'Illuminate\\Support\\Facades\\Event',
              'log' => 'Illuminate\\Support\\Facades\\Log',
              'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
              'serviceprovider' => 'Illuminate\\Support\\ServiceProvider',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'registerRateLimiters',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Register route and panel rate limiters in one place.
     *
     * These limiters are stateless and safe for Octane worker reuse.
     */',
             'namespace' => 'App\\Providers',
             'uses' => 
            array (
              'vendorregistered' => 'App\\Events\\VendorRegistered',
              'processvendorregisteredsideeffects' => 'App\\Jobs\\ProcessVendorRegisteredSideEffects',
              'filamentimageoptimizer' => 'App\\Support\\Filament\\FilamentImageOptimizer',
              'failed' => 'Illuminate\\Auth\\Events\\Failed',
              'logout' => 'Illuminate\\Auth\\Events\\Logout',
              'request' => 'Illuminate\\Http\\Request',
              'limit' => 'Illuminate\\Cache\\RateLimiting\\Limit',
              'event' => 'Illuminate\\Support\\Facades\\Event',
              'log' => 'Illuminate\\Support\\Facades\\Log',
              'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
              'serviceprovider' => 'Illuminate\\Support\\ServiceProvider',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'registerVendorEventListeners',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'registerAuthActivityListeners',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'buildDeviceMetadata',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, mixed>
     */',
             'namespace' => 'App\\Providers',
             'uses' => 
            array (
              'vendorregistered' => 'App\\Events\\VendorRegistered',
              'processvendorregisteredsideeffects' => 'App\\Jobs\\ProcessVendorRegisteredSideEffects',
              'filamentimageoptimizer' => 'App\\Support\\Filament\\FilamentImageOptimizer',
              'failed' => 'Illuminate\\Auth\\Events\\Failed',
              'logout' => 'Illuminate\\Auth\\Events\\Logout',
              'request' => 'Illuminate\\Http\\Request',
              'limit' => 'Illuminate\\Cache\\RateLimiting\\Limit',
              'event' => 'Illuminate\\Support\\Facades\\Event',
              'log' => 'Illuminate\\Support\\Facades\\Log',
              'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
              'serviceprovider' => 'Illuminate\\Support\\ServiceProvider',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'detectBrowser',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'ua',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'detectBrowserVersion',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'ua',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        8 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'detectOS',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'ua',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        9 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'detectOSVersion',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'ua',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        10 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'detectDeviceType',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'ua',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        11 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'detectNetworkType',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
    1 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Providers\\SgiSecurityHeadersMiddleware',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'mixed',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'next',
               'type' => 'Closure',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Providers/Filament/BackofficePanelProvider.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Providers\\Filament\\BackofficePanelProvider',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\PanelProvider',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'panel',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Filament\\Panel',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'panel',
               'type' => 'Filament\\Panel',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'resolveOptionalPlugins',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<int, mixed>
     */',
             'namespace' => 'App\\Providers\\Filament',
             'uses' => 
            array (
              'login' => 'App\\Filament\\Pages\\Auth\\Login',
              'requestpasswordreset' => 'App\\Filament\\Pages\\Auth\\PasswordReset\\RequestPasswordReset',
              'datepicker' => 'Filament\\Forms\\Components\\DatePicker',
              'authenticate' => 'Filament\\Http\\Middleware\\Authenticate',
              'authenticatesession' => 'Filament\\Http\\Middleware\\AuthenticateSession',
              'disablebladeiconcomponents' => 'Filament\\Http\\Middleware\\DisableBladeIconComponents',
              'dispatchservingfilamentevent' => 'Filament\\Http\\Middleware\\DispatchServingFilamentEvent',
              'pages' => 'Filament\\Pages',
              'panel' => 'Filament\\Panel',
              'panelprovider' => 'Filament\\PanelProvider',
              'color' => 'Filament\\Support\\Colors\\Color',
              'textcolumn' => 'Filament\\Tables\\Columns\\TextColumn',
              'widgets' => 'Filament\\Widgets',
              'addqueuedcookiestoresponse' => 'Illuminate\\Cookie\\Middleware\\AddQueuedCookiesToResponse',
              'encryptcookies' => 'Illuminate\\Cookie\\Middleware\\EncryptCookies',
              'verifycsrftoken' => 'Illuminate\\Foundation\\Http\\Middleware\\VerifyCsrfToken',
              'substitutebindings' => 'Illuminate\\Routing\\Middleware\\SubstituteBindings',
              'startsession' => 'Illuminate\\Session\\Middleware\\StartSession',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'shareerrorsfromsession' => 'Illuminate\\View\\Middleware\\ShareErrorsFromSession',
              'activitylogplugin' => 'Rmsramos\\Activitylog\\ActivitylogPlugin',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'brandingAssetUrl',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'fileName',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'brandingAssetUrlFromCandidates',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  list<string>  $fileNames
     */',
             'namespace' => 'App\\Providers\\Filament',
             'uses' => 
            array (
              'login' => 'App\\Filament\\Pages\\Auth\\Login',
              'requestpasswordreset' => 'App\\Filament\\Pages\\Auth\\PasswordReset\\RequestPasswordReset',
              'datepicker' => 'Filament\\Forms\\Components\\DatePicker',
              'authenticate' => 'Filament\\Http\\Middleware\\Authenticate',
              'authenticatesession' => 'Filament\\Http\\Middleware\\AuthenticateSession',
              'disablebladeiconcomponents' => 'Filament\\Http\\Middleware\\DisableBladeIconComponents',
              'dispatchservingfilamentevent' => 'Filament\\Http\\Middleware\\DispatchServingFilamentEvent',
              'pages' => 'Filament\\Pages',
              'panel' => 'Filament\\Panel',
              'panelprovider' => 'Filament\\PanelProvider',
              'color' => 'Filament\\Support\\Colors\\Color',
              'textcolumn' => 'Filament\\Tables\\Columns\\TextColumn',
              'widgets' => 'Filament\\Widgets',
              'addqueuedcookiestoresponse' => 'Illuminate\\Cookie\\Middleware\\AddQueuedCookiesToResponse',
              'encryptcookies' => 'Illuminate\\Cookie\\Middleware\\EncryptCookies',
              'verifycsrftoken' => 'Illuminate\\Foundation\\Http\\Middleware\\VerifyCsrfToken',
              'substitutebindings' => 'Illuminate\\Routing\\Middleware\\SubstituteBindings',
              'startsession' => 'Illuminate\\Session\\Middleware\\StartSession',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'shareerrorsfromsession' => 'Illuminate\\View\\Middleware\\ShareErrorsFromSession',
              'activitylogplugin' => 'Rmsramos\\Activitylog\\ActivitylogPlugin',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'fileNames',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Providers/Filament/PublicVendorPanelProvider.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Providers\\Filament\\PublicVendorPanelProvider',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Filament\\PanelProvider',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'panel',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Filament\\Panel',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'panel',
               'type' => 'Filament\\Panel',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'brandingAssetUrl',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'fileName',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'brandingAssetUrlFromCandidates',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  list<string>  $fileNames
     */',
             'namespace' => 'App\\Providers\\Filament',
             'uses' => 
            array (
              'publicvendorregistrationpage' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
              'vendorregistrationsuccesspage' => 'App\\Filament\\Public\\Pages\\VendorRegistrationSuccessPage',
              'disablebladeiconcomponents' => 'Filament\\Http\\Middleware\\DisableBladeIconComponents',
              'dispatchservingfilamentevent' => 'Filament\\Http\\Middleware\\DispatchServingFilamentEvent',
              'panel' => 'Filament\\Panel',
              'panelprovider' => 'Filament\\PanelProvider',
              'color' => 'Filament\\Support\\Colors\\Color',
              'panelsrenderhook' => 'Filament\\View\\PanelsRenderHook',
              'addqueuedcookiestoresponse' => 'Illuminate\\Cookie\\Middleware\\AddQueuedCookiesToResponse',
              'encryptcookies' => 'Illuminate\\Cookie\\Middleware\\EncryptCookies',
              'verifycsrftoken' => 'Illuminate\\Foundation\\Http\\Middleware\\VerifyCsrfToken',
              'substitutebindings' => 'Illuminate\\Routing\\Middleware\\SubstituteBindings',
              'startsession' => 'Illuminate\\Session\\Middleware\\StartSession',
              'route' => 'Illuminate\\Support\\Facades\\Route',
              'storage' => 'Illuminate\\Support\\Facades\\Storage',
              'shareerrorsfromsession' => 'Illuminate\\View\\Middleware\\ShareErrorsFromSession',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'fileNames',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Providers/HorizonServiceProvider.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Providers\\HorizonServiceProvider',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Laravel\\Horizon\\HorizonApplicationServiceProvider',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'boot',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Bootstrap any application services.
     */',
             'namespace' => 'App\\Providers',
             'uses' => 
            array (
              'gate' => 'Illuminate\\Support\\Facades\\Gate',
              'horizon' => 'Laravel\\Horizon\\Horizon',
              'horizonapplicationserviceprovider' => 'Laravel\\Horizon\\HorizonApplicationServiceProvider',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'gate',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Register the Horizon gate.
     *
     * This gate determines who can access Horizon in non-local environments.
     */',
             'namespace' => 'App\\Providers',
             'uses' => 
            array (
              'gate' => 'Illuminate\\Support\\Facades\\Gate',
              'horizon' => 'Laravel\\Horizon\\Horizon',
              'horizonapplicationserviceprovider' => 'Laravel\\Horizon\\HorizonApplicationServiceProvider',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Support/Filament/FilamentImageOptimizer.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Support\\Filament\\FilamentImageOptimizer',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => true,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'registerMacros',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getSettings',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'component',
               'type' => 'object',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'setSetting',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'component',
               'type' => 'object',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'key',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => 'mixed',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'isComponentHooked',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'component',
               'type' => 'object',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'markComponentAsHooked',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'component',
               'type' => 'object',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/app/app/Support/MediaLibrary/MasterVendorPathGenerator.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Support\\MediaLibrary\\MasterVendorPathGenerator',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
        0 => 'Spatie\\MediaLibrary\\Support\\PathGenerator\\PathGenerator',
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getPath',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'media',
               'type' => 'Spatie\\MediaLibrary\\MediaCollections\\Models\\Media',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getPathForConversions',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'media',
               'type' => 'Spatie\\MediaLibrary\\MediaCollections\\Models\\Media',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getPathForResponsiveImages',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'media',
               'type' => 'Spatie\\MediaLibrary\\MediaCollections\\Models\\Media',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
); },
];
