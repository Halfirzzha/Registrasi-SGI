<?php declare(strict_types = 1);

// ftm-/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v4-2.3.2',
   'data' => 
  array (
    0 => 
    array (
      'db0784186366947faff68a83abaf9807' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '5ca3700d6bb40829c8122458a702259f' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Filament\\Pages\\Concerns',
         'uses' => 
        array (
          'closure' => 'Closure',
          'filament' => 'Filament\\Facades\\Filament',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'ad51dde30989d421bf68576c6c4b9e92' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Filament\\Pages\\Concerns',
         'uses' => 
        array (
          'closure' => 'Closure',
          'filament' => 'Filament\\Facades\\Filament',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'hasDatabaseTransactions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'dfa78c50056bb8ef79fcac7e6d5320a0' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Filament\\Pages\\Concerns',
         'uses' => 
        array (
          'closure' => 'Closure',
          'filament' => 'Filament\\Facades\\Filament',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'beginDatabaseTransaction',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '834cc0d7d0fc60e67ca4f2c07ea8d250' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Filament\\Pages\\Concerns',
         'uses' => 
        array (
          'closure' => 'Closure',
          'filament' => 'Filament\\Facades\\Filament',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'commitDatabaseTransaction',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'c6299457aa37a8a870afd5529385157a' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Filament\\Pages\\Concerns',
         'uses' => 
        array (
          'closure' => 'Closure',
          'filament' => 'Filament\\Facades\\Filament',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'rollBackDatabaseTransaction',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '33a49b54110d7bdf37120614768eafa6' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Filament\\Pages\\Concerns',
         'uses' => 
        array (
          'closure' => 'Closure',
          'filament' => 'Filament\\Facades\\Filament',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'wrapInDatabaseTransaction',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'Filament\\Pages\\Concerns\\CanUseDatabaseTransactions',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '9280da1b88920bc2b9b1398f3d6bd9ed' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Filament\\Pages\\Concerns',
         'uses' => 
        array (
          'closure' => 'Closure',
          'action' => 'Filament\\Actions\\Action',
          'actiongroup' => 'Filament\\Actions\\ActionGroup',
          'invalidargumentexception' => 'InvalidArgumentException',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '3648ff913beb66b1f5fcccb1c7775bfa' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Filament\\Pages\\Concerns',
         'uses' => 
        array (
          'closure' => 'Closure',
          'action' => 'Filament\\Actions\\Action',
          'actiongroup' => 'Filament\\Actions\\ActionGroup',
          'invalidargumentexception' => 'InvalidArgumentException',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'bootedInteractsWithFormActions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '409feedb037de2cea0346ec32d12b021' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Filament\\Pages\\Concerns',
         'uses' => 
        array (
          'closure' => 'Closure',
          'action' => 'Filament\\Actions\\Action',
          'actiongroup' => 'Filament\\Actions\\ActionGroup',
          'invalidargumentexception' => 'InvalidArgumentException',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'cacheFormActions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'ca16b984a638873466d2d5bf3be008b4' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Filament\\Pages\\Concerns',
         'uses' => 
        array (
          'closure' => 'Closure',
          'action' => 'Filament\\Actions\\Action',
          'actiongroup' => 'Filament\\Actions\\ActionGroup',
          'invalidargumentexception' => 'InvalidArgumentException',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'getCachedFormActions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'c2fd02ed0edc76eaed6021b7e4cfaeb8' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Filament\\Pages\\Concerns',
         'uses' => 
        array (
          'closure' => 'Closure',
          'action' => 'Filament\\Actions\\Action',
          'actiongroup' => 'Filament\\Actions\\ActionGroup',
          'invalidargumentexception' => 'InvalidArgumentException',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'getFormActions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '5c853e75699f38fef4b168722224a497' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Filament\\Pages\\Concerns',
         'uses' => 
        array (
          'closure' => 'Closure',
          'action' => 'Filament\\Actions\\Action',
          'actiongroup' => 'Filament\\Actions\\ActionGroup',
          'invalidargumentexception' => 'InvalidArgumentException',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'hasFullWidthFormActions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'Filament\\Pages\\Concerns\\InteractsWithFormActions',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '30f34e54ca420030d2e73102f7d873cf' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'DanHarrin\\LivewireRateLimiting',
         'uses' => 
        array (
          'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
          'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '83bb17291fcde9a719656a5ff36930b2' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'DanHarrin\\LivewireRateLimiting',
         'uses' => 
        array (
          'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
          'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'clearRateLimiter',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '9366e5d05413799e65a1b502a86f64e6' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'DanHarrin\\LivewireRateLimiting',
         'uses' => 
        array (
          'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
          'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'getRateLimitKey',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '8d5cd00b078e7c3fa0d9d9cd963dc032' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'DanHarrin\\LivewireRateLimiting',
         'uses' => 
        array (
          'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
          'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'hitRateLimiter',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '5b9d2fba8e3c27d8d8eed73f3cfea869' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'DanHarrin\\LivewireRateLimiting',
         'uses' => 
        array (
          'toomanyrequestsexception' => 'DanHarrin\\LivewireRateLimiting\\Exceptions\\TooManyRequestsException',
          'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
        ),
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'rateLimit',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
         'traitData' => 
        array (
          0 => '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php',
          1 => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
          2 => 'DanHarrin\\LivewireRateLimiting\\WithRateLimiting',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '2171e9cbb34c9d69bd1b1bea029a7169' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'mount',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'b477df6575705ef9b9ca3c407e56d814' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'register',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'e96c53912d4a1ca3985d8ad77282be86' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'getSlug',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '429005a9cb3c937e9fedfc5d85334460' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'getTitle',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '555c9ffd496b5b0904d2d2c1f1c0458f' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'getHeading',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '4aa7d4c13910f39305e29016c0e38d94' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'getSubheading',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'a9fb22713dc1fcfabcb1b08b1c8ee014' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'hasLogo',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '5ca146bfd8ab1abde2dea20d2726f79e' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'form',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '0e1627055adae513f3448496842b9ae7' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'isTurnstileEnabled',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '9da1c3e0158dbca2995ec4ee12f3036e' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'verifyTurnstileToken',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '755ebf0c5bba9526ba21a1ce3a854a38' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'prepareVendorPayload',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'f065c7a9ee95e8a74587717996c8b1a3' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'coreIdentityStep',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '75091772f833ab57f6247583d50d044e' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'contactAndBankingStep',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'f88a57f005b5a550ae73fc3a82151223' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'legalIdentityStep',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '8a474fbe6e6e74ff704526fb77703d05' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'taxComplianceStep',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '94fda0b5954f00fb8c25a1facdaf5ec8' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'transporterStep',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '08c5e57d9ba05b94e9553072fb5c73c4' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'picStructureStep',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'a1d3f5090634928850396450f6a1f67c' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'picRepeater',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'f395a96bfcf631aaa4e1ee2eed49dad2' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'emptyPicRow',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'f7586c43c882675555495e4337591992' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'entityTypeOptions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'dd73d613cae4c7a0bd4630e304855012' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'fleetOwnershipOptions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '174f748717269506350c286dea328be4' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'serviceTypeOptions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '172e416b4acfb5459b476836a67ebe49' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'workAreaOptions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'e79974b755900a6fc09d167615dd062e' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'monitoringMethodOptions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'fad2e722dc4aa1479dbd286522e5117d' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'supportCustomerOptions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '8da52684ff356cd72a65d18aaf6545c6' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'digitsOnlyInputAttributes',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'b0ba35c15fd2138330f59236c3335b44' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'identityLegalDirectory',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '8a9c8708e9ba8d855062c31b2b49aff7' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'taxDirectory',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'eaa4d03130cc280344c1a564dfa035d2' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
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
         'className' => 'App\\Filament\\Public\\Pages\\PublicVendorRegistrationPage',
         'functionName' => 'generateReadableStorageFileName',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
    ),
    1 => 
    array (
      '/app/app/Filament/Public/Pages/PublicVendorRegistrationPage.php' => 'f3e9ca9e644a3a6ef36d6a1e6f8fcfcab39f338efbf4ba51918e7d3d64b7b703',
      '/app/vendor/composer/../filament/filament/src/Pages/Concerns/CanUseDatabaseTransactions.php' => '0b84cd84ea9618dc9486a4914813529cd732dbd426d034512d523ef16698dd3e',
      '/app/vendor/composer/../filament/filament/src/Pages/Concerns/InteractsWithFormActions.php' => '07844206295dbc0b58e8c428719c195f8dbb72cb7fd78fafcd41bb3bcdd9b458',
      '/app/vendor/composer/../danharrin/livewire-rate-limiting/src/WithRateLimiting.php' => '308fdf711d525ee7864bad9461307a5004ae6c343419070e68d3eecd591bb494',
    ),
  ),
));