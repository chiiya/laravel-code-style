<?php declare(strict_types=1);

namespace Chiiya\LaravelCodeStyle;

use Chiiya\CodeStyle\CodeStyle as BaseCodeStyle;
use Rector\Carbon\Rector\FuncCall\DateFuncCallToCarbonRector;
use Rector\Carbon\Rector\FuncCall\TimeFuncCallToCarbonRector;
use Rector\Carbon\Rector\MethodCall\DateTimeMethodCallToCarbonRector;
use Rector\Carbon\Rector\New_\DateTimeInstanceToCarbonRector;
use Rector\Config\RectorConfig;
use RectorLaravel\Rector\ArrayDimFetch\EnvVariableToEnvHelperRector;
use RectorLaravel\Rector\ArrayDimFetch\RequestVariablesToRequestFacadeRector;
use RectorLaravel\Rector\ArrayDimFetch\ServerVariableToRequestFacadeRector;
use RectorLaravel\Rector\ArrayDimFetch\SessionVariableToSessionFacadeRector;
use RectorLaravel\Rector\Assign\CallOnAppArrayAccessToStandaloneAssignRector;
use RectorLaravel\Rector\BooleanNot\AvoidNegatedCollectionContainsOrDoesntContainRector;
use RectorLaravel\Rector\Cast\DatabaseExpressionCastsToMethodCallRector;
use RectorLaravel\Rector\Class_\AddExtendsAnnotationToModelFactoriesRector;
use RectorLaravel\Rector\Class_\AddMockConsoleOutputFalseToConsoleTestsRector;
use RectorLaravel\Rector\Class_\AnonymousMigrationsRector;
use RectorLaravel\Rector\Class_\ReplaceExpectsMethodsInTestsRector;
use RectorLaravel\Rector\Class_\ReplaceQueueTraitsWithQueueableRector;
use RectorLaravel\Rector\Class_\UnifyModelDatesWithCastsRector;
use RectorLaravel\Rector\ClassMethod\AddGenericReturnTypeToRelationsRector;
use RectorLaravel\Rector\ClassMethod\AddParentBootToModelClassMethodRector;
use RectorLaravel\Rector\ClassMethod\AddParentRegisterToEventServiceProviderRector;
use RectorLaravel\Rector\ClassMethod\MakeModelAttributesAndScopesProtectedRector;
use RectorLaravel\Rector\ClassMethod\ScopeNamedClassMethodToScopeAttributedClassMethodRector;
use RectorLaravel\Rector\Coalesce\ApplyDefaultInsteadOfNullCoalesceRector;
use RectorLaravel\Rector\Expr\AppEnvironmentComparisonToParameterRector;
use RectorLaravel\Rector\FuncCall\AppToResolveRector;
use RectorLaravel\Rector\FuncCall\ConfigToTypedConfigMethodCallRector;
use RectorLaravel\Rector\FuncCall\DispatchNonShouldQueueToDispatchSyncRector;
use RectorLaravel\Rector\FuncCall\NotFilledBlankFuncCallToBlankFilledFuncCallRector;
use RectorLaravel\Rector\FuncCall\NowFuncWithStartOfDayMethodCallToTodayFuncRector;
use RectorLaravel\Rector\FuncCall\RemoveDumpDataDeadCodeRector;
use RectorLaravel\Rector\FuncCall\RemoveRedundantValueCallsRector;
use RectorLaravel\Rector\FuncCall\RemoveRedundantWithCallsRector;
use RectorLaravel\Rector\FuncCall\SleepFuncToSleepStaticCallRector;
use RectorLaravel\Rector\FuncCall\ThrowIfAndThrowUnlessExceptionsToUseClassStringRector;
use RectorLaravel\Rector\FuncCall\TypeHintTappableCallRector;
use RectorLaravel\Rector\If_\AbortIfRector;
use RectorLaravel\Rector\If_\ReportIfRector;
use RectorLaravel\Rector\If_\ThrowIfRector;
use RectorLaravel\Rector\MethodCall\AssertSeeToAssertSeeHtmlRector;
use RectorLaravel\Rector\MethodCall\AssertStatusToAssertMethodRector;
use RectorLaravel\Rector\MethodCall\AvoidNegatedCollectionFilterOrRejectRector;
use RectorLaravel\Rector\MethodCall\ContainerBindConcreteWithClosureOnlyRector;
use RectorLaravel\Rector\MethodCall\ConvertEnumerableToArrayToAllRector;
use RectorLaravel\Rector\MethodCall\DatabaseExpressionToStringToMethodCallRector;
use RectorLaravel\Rector\MethodCall\DateWhereClauseToShorthandRector;
use RectorLaravel\Rector\MethodCall\EloquentWhereRelationTypeHintingParameterRector;
use RectorLaravel\Rector\MethodCall\EloquentWhereTypeHintClosureParameterRector;
use RectorLaravel\Rector\MethodCall\JsonCallToExplicitJsonCallRector;
use RectorLaravel\Rector\MethodCall\RefactorBlueprintGeometryColumnsRector;
use RectorLaravel\Rector\MethodCall\ReplaceWithoutJobsEventsAndNotificationsWithFacadeFakeRector;
use RectorLaravel\Rector\MethodCall\ReverseConditionableMethodCallRector;
use RectorLaravel\Rector\MethodCall\UnaliasCollectionMethodsRector;
use RectorLaravel\Rector\MethodCall\ValidationRuleArrayStringValueToArrayRector;
use RectorLaravel\Rector\MethodCall\WhereNullComparisonToWhereNullRector;
use RectorLaravel\Rector\MethodCall\WhereToWhereLikeRector;
use RectorLaravel\Rector\PropertyFetch\OptionalToNullsafeOperatorRector;
use RectorLaravel\Rector\PropertyFetch\ReplaceFakerInstanceWithHelperRector;
use RectorLaravel\Rector\PropertyFetch\ReplaceFakerPropertyFetchWithMethodCallRector;
use RectorLaravel\Rector\StaticCall\CarbonSetTestNowToTravelToRector;
use RectorLaravel\Rector\StaticCall\EloquentMagicMethodToQueryBuilderRector;
use RectorLaravel\Rector\StaticCall\Redirect301ToPermanentRedirectRector;
use RectorLaravel\Rector\StaticCall\ReplaceAssertTimesSendWithAssertSentTimesRector;
use RectorLaravel\Rector\StaticCall\RequestStaticValidateToInjectRector;
use RectorLaravel\Rector\StaticCall\RouteActionCallableRector;

return static function (RectorConfig $config): void {
    $config->import(BaseCodeStyle::RECTOR);
    $config->rules([
        // Carbon
        DateFuncCallToCarbonRector::class,
        TimeFuncCallToCarbonRector::class,
        DateTimeMethodCallToCarbonRector::class,
        DateTimeInstanceToCarbonRector::class,
        // Laravel
        EnvVariableToEnvHelperRector::class,
        RequestVariablesToRequestFacadeRector::class,
        ServerVariableToRequestFacadeRector::class,
        SessionVariableToSessionFacadeRector::class,
        CallOnAppArrayAccessToStandaloneAssignRector::class,
        AvoidNegatedCollectionContainsOrDoesntContainRector::class,
        DatabaseExpressionCastsToMethodCallRector::class,
        AddGenericReturnTypeToRelationsRector::class,
        AddParentBootToModelClassMethodRector::class,
        AddParentRegisterToEventServiceProviderRector::class,
        MakeModelAttributesAndScopesProtectedRector::class,
        AddExtendsAnnotationToModelFactoriesRector::class,
        AddMockConsoleOutputFalseToConsoleTestsRector::class,
        AnonymousMigrationsRector::class,
        ReplaceExpectsMethodsInTestsRector::class,
        ReplaceQueueTraitsWithQueueableRector::class,
        UnifyModelDatesWithCastsRector::class,
        ApplyDefaultInsteadOfNullCoalesceRector::class,
        AppEnvironmentComparisonToParameterRector::class,
        AppToResolveRector::class,
        ConfigToTypedConfigMethodCallRector::class,
        DispatchNonShouldQueueToDispatchSyncRector::class,
        NotFilledBlankFuncCallToBlankFilledFuncCallRector::class,
        NowFuncWithStartOfDayMethodCallToTodayFuncRector::class,
        RemoveDumpDataDeadCodeRector::class,
        RemoveRedundantValueCallsRector::class,
        RemoveRedundantWithCallsRector::class,
        SleepFuncToSleepStaticCallRector::class,
        ThrowIfAndThrowUnlessExceptionsToUseClassStringRector::class,
        TypeHintTappableCallRector::class,
        AbortIfRector::class,
        ReportIfRector::class,
        ThrowIfRector::class,
        AssertSeeToAssertSeeHtmlRector::class,
        AssertStatusToAssertMethodRector::class,
        AvoidNegatedCollectionFilterOrRejectRector::class,
        ConvertEnumerableToArrayToAllRector::class,
        DatabaseExpressionToStringToMethodCallRector::class,
        DateWhereClauseToShorthandRector::class,
        EloquentWhereRelationTypeHintingParameterRector::class,
        EloquentWhereTypeHintClosureParameterRector::class,
        JsonCallToExplicitJsonCallRector::class,
        RefactorBlueprintGeometryColumnsRector::class,
        ReplaceWithoutJobsEventsAndNotificationsWithFacadeFakeRector::class,
        ReverseConditionableMethodCallRector::class,
        UnaliasCollectionMethodsRector::class,
        ValidationRuleArrayStringValueToArrayRector::class,
        WhereNullComparisonToWhereNullRector::class,
        OptionalToNullsafeOperatorRector::class,
        ReplaceFakerInstanceWithHelperRector::class,
        ReplaceFakerPropertyFetchWithMethodCallRector::class,
        CarbonSetTestNowToTravelToRector::class,
        EloquentMagicMethodToQueryBuilderRector::class,
        Redirect301ToPermanentRedirectRector::class,
        ReplaceAssertTimesSendWithAssertSentTimesRector::class,
        RequestStaticValidateToInjectRector::class,
        RouteActionCallableRector::class,
        ScopeNamedClassMethodToScopeAttributedClassMethodRector::class,
        ContainerBindConcreteWithClosureOnlyRector::class,
        WhereToWhereLikeRector::class,
    ]);
};
