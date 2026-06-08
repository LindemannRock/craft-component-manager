<?php
/**
 * Component Manager plugin for Craft CMS 5.x
 *
 * @link      https://lindemannrock.com
 * @copyright Copyright (c) 2025 LindemannRock
 */

namespace lindemannrock\componentmanager\controllers;

use Craft;
use craft\base\Model;
use craft\web\Controller;
use lindemannrock\base\helpers\SettingsPostHelper;
use lindemannrock\componentmanager\ComponentManager;
use lindemannrock\componentmanager\models\Settings;
use lindemannrock\logginglibrary\traits\LoggingTrait;
use yii\web\Response;

/**
 * Settings Controller
 *
 * @since 1.0.0
 */
class SettingsController extends Controller
{
    use LoggingTrait;

    /**
     * @inheritdoc
     */
    public function init(): void
    {
        parent::init();
        $this->setLoggingHandle('component-manager');
    }

    /**
     * @inheritdoc
     */
    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $this->requirePermission('accessPlugin-component-manager');

        return true;
    }

    /**
     * Settings index - redirect to general
     *
     * @return Response
     */
    public function actionIndex(): Response
    {
        return $this->redirect('component-manager/settings/general');
    }
    
    /**
     * General settings
     *
     * @return Response
     */
    public function actionGeneral(): Response
    {
        $plugin = ComponentManager::getInstance();
        $settings = $plugin->getSettings();
        
        return $this->renderTemplate('component-manager/settings/general', [
            'plugin' => $plugin,
            'settings' => $settings,
            'pluginName' => $plugin->name,
        ]);
    }
    
    /**
     * Paths settings
     *
     * @return Response
     */
    public function actionPaths(): Response
    {
        $plugin = ComponentManager::getInstance();
        $settings = $plugin->getSettings();
        
        return $this->renderTemplate('component-manager/settings/paths', [
            'plugin' => $plugin,
            'settings' => $settings,
            'pluginName' => $plugin->name,
        ]);
    }
    
    /**
     * Features settings
     *
     * @return Response
     */
    public function actionFeatures(): Response
    {
        $plugin = ComponentManager::getInstance();
        $settings = $plugin->getSettings();
        
        return $this->renderTemplate('component-manager/settings/features', [
            'plugin' => $plugin,
            'settings' => $settings,
            'pluginName' => $plugin->name,
        ]);
    }
    
    /**
     * Discovery settings
     *
     * @return Response
     */
    public function actionDiscovery(): Response
    {
        $plugin = ComponentManager::getInstance();
        $settings = $plugin->getSettings();
        
        return $this->renderTemplate('component-manager/settings/discovery', [
            'plugin' => $plugin,
            'settings' => $settings,
            'pluginName' => $plugin->name,
        ]);
    }
    
    /**
     * Component Library settings
     *
     * @return Response
     */
    public function actionLibrary(): Response
    {
        $plugin = ComponentManager::getInstance();
        $settings = $plugin->getSettings();
        
        return $this->renderTemplate('component-manager/settings/library', [
            'plugin' => $plugin,
            'settings' => $settings,
            'pluginName' => $plugin->name,
        ]);
    }
    
    /**
     * Interface settings
     *
     * @return Response
     * @since 5.1.0
     */
    public function actionInterface(): Response
    {
        $plugin = ComponentManager::getInstance();
        $settings = $plugin->getSettings();

        return $this->renderTemplate('component-manager/settings/interface', [
            'plugin' => $plugin,
            'settings' => $settings,
            'pluginName' => $plugin->name,
        ]);
    }

    /**
     * Maintenance settings
     *
     * @return Response
     */
    public function actionMaintenance(): Response
    {
        $plugin = ComponentManager::getInstance();
        $settings = $plugin->getSettings();

        return $this->renderTemplate('component-manager/settings/maintenance', [
            'plugin' => $plugin,
            'settings' => $settings,
            'pluginName' => $plugin->name,
        ]);
    }

    /**
     * Save settings
     *
     * @return Response|null
     */
    public function actionSave(): ?Response
    {
        $this->requirePostRequest();

        $plugin = ComponentManager::getInstance();
        $section = $this->_validSettingsSection(
            $this->request->getBodyParam('section', 'general'),
        );

        // Load current settings from database
        $settings = Settings::loadFromDatabase();

        // Get only the posted settings (fields from the current page)
        $settingsData = Craft::$app->getRequest()->getBodyParam('settings', []);

        $result = SettingsPostHelper::apply(
            model: $settings,
            postedValues: is_array($settingsData) ? $settingsData : [],
            allowedAttributes: $this->_validationAttributesForSection($section),
            shouldSkipAttribute: fn(string $attribute): bool => $settings->isOverriddenByConfig($attribute),
            adapters: [
                'componentPaths' => self::multilineArrayAdapter(...),
                'ignoreFolders' => self::multilineArrayAdapter(...),
                'ignorePatterns' => self::multilineArrayAdapter(...),
                'metadataFields' => self::multilineArrayAdapter(...),
            ],
        );

        $attributesToValidate = $result->attributesToValidate;

        // Validate only current section attributes
        if ($result->hasErrors || !$settings->validate($attributesToValidate)) {
            $this->logError('Settings validation failed', ['errors' => $settings->getErrors()]);
            Craft::$app->getSession()->setError(Craft::t('component-manager', 'Could not save settings.'));

            $template = "component-manager/settings/{$section}";

            return $this->renderTemplate($template, [
                'settings' => $settings,
                'plugin' => $plugin,
                'pluginName' => $plugin->name,
            ]);
        }

        // Save only current section attributes
        if ($settings->saveToDatabase($attributesToValidate)) {
            $this->logInfo('Settings saved successfully');

            // Clear component cache when settings change
            $plugin->cache->clearCache();

            Craft::$app->getSession()->setNotice(Craft::t('component-manager', 'Settings saved.'));
        } else {
            $this->logError('Failed to save settings to database');
            Craft::$app->getSession()->setError(Craft::t('component-manager', 'Could not save settings.'));
            return null;
        }

        return $this->redirectToPostedUrl();
    }

    /**
     * Validate and sanitize the settings section parameter
     *
     * @param string $section The section from POST data
     * @return string A validated section name
     */
    private function _validSettingsSection(string $section): string
    {
        $allowed = ['general', 'paths', 'features', 'discovery', 'library', 'interface', 'maintenance'];

        return in_array($section, $allowed, true) ? $section : 'general';
    }

    /**
     * Get settings attributes that belong to a section
     *
     * @param string $section
     * @return array<int, string>
     */
    private function _validationAttributesForSection(string $section): array
    {
        return match ($section) {
            'general' => ['pluginName', 'defaultSlotName', 'logLevel'],
            'paths' => ['componentPaths', 'defaultPath', 'componentExtension'],
            'features' => [
                'enablePropValidation',
                'enableCache',
                'cacheDuration',
                'enableDebugMode',
                'enableUsageTracking',
                'enableInheritance',
                'enableDocumentation',
                'allowInlineComponents',
            ],
            'discovery' => ['allowNesting', 'maxNestingDepth', 'ignoreFolders', 'ignorePatterns'],
            'library' => ['enableComponentLibrary', 'showComponentSource', 'enableLivePreview', 'metadataFields'],
            'interface' => ['itemsPerPage'],
            default => [],
        };
    }

    /**
     * @return array<int, mixed>
     */
    private static function multilineArrayAdapter(mixed $value, string $attribute, Model $model): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (!is_scalar($value) && !$value instanceof \Stringable) {
            return [];
        }

        $lines = preg_split('/\R/', (string)$value);
        if ($lines === false) {
            return [];
        }

        return array_values(array_filter(array_map('trim', $lines), static fn(string $line): bool => $line !== ''));
    }
}
