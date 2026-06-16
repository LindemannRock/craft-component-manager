<?php
/**
 * Component Manager plugin for Craft CMS 5.x
 *
 * @link      https://lindemannrock.com
 * @copyright Copyright (c) 2026 LindemannRock
 */

return [
    // Plugin meta
    'Component Manager' => 'Component Manager',
    'Organize components, validate props, and document your design system from one control panel workspace.' => 'Organiser komponenter, valider props og dokumentér dit designsystem fra ét kontrolpanelarbejdsområde.',
    'Open Component Manager' => 'Åbn Component Manager',

    // Navigation
    'Components' => 'Komponenter',
    'Documentation' => 'Dokumentation',
    'Logs' => 'Logfiler',
    'Settings' => 'Indstillinger',
    'View logs' => 'Vis logfiler',
    'View system logs' => 'Vis systemlogfiler',
    'Download system logs' => 'Download systemlogfiler',

    // Common
    'Yes' => 'Ja',
    'No' => 'Nej',
    'Enabled' => 'Aktiveret',
    'Disabled' => 'Deaktiveret',
    'Default' => 'Standard',
    'Required' => 'Påkrævet',
    'Example' => 'Eksempel',
    'Name' => 'Navn',
    'Type' => 'Type',
    'Description' => 'Beskrivelse',
    'Copy' => 'Kopiér',
    'Copy Code' => 'Kopiér kode',
    'Copy Usage' => 'Kopiér brug',
    'Apply Changes' => 'Anvend ændringer',
    'Configure Paths' => 'Konfigurer stier',
    'Go to Features Settings' => 'Gå til funktionsindstillinger',

    // Element
    'Component' => 'Komponent',
    'All Components' => 'Alle komponenter',
    'Handle' => 'Handle',
    'Category' => 'Kategori',
    'Path' => 'Sti',
    'Props' => 'Props',
    'Slots' => 'Slots',

    // Controller messages
    'Settings saved.' => 'Indstillinger gemt.',
    'Could not save settings.' => 'Kunne ikke gemme indstillingerne.',
    'Component documentation is disabled. Enable it in the plugin settings.' => 'Komponentdokumentation er deaktiveret. Aktiver den i plugin-indstillingerne.',
    'Component cache cleared successfully.' => 'Komponentcachen er tømt.',
    'Component not found' => 'Komponent ikke fundet',

    // Settings: General
    'General' => 'Generelt',
    'General Settings' => 'Generelle indstillinger',
    'Default Slot Name' => 'Standard slot-navn',
    'Name of the default slot for component content' => 'Navnet på standardslotten til komponentindhold',
    'Logging Settings' => 'Logindstillinger',

    // Settings: Discovery
    'Discovery' => 'Registrering',
    'Discovery Settings' => 'Registreringsindstillinger',
    'Allow Nesting' => 'Tillad indlejring',
    'Allow nested folder organization for components' => 'Tillad indlejret mappeorganisering for komponenter',
    'Max Nesting Depth' => 'Maksimal indlejringsdybde',
    'Maximum folder nesting depth (0 = unlimited)' => 'Maksimal indlejringsdybde for mapper (0 = ubegrænset)',
    'Ignore Folders' => 'Ignorer mapper',
    'Folders to ignore when discovering components (one per line)' => 'Mapper der skal ignoreres ved registrering af komponenter (én pr. linje)',
    'Ignore Patterns' => 'Ignorer mønstre',
    'File patterns to ignore when discovering components (one per line)' => 'Filmønstre der skal ignoreres ved registrering af komponenter (ét pr. linje)',

    // Settings: Features
    'Features' => 'Funktioner',
    'Enable Prop Validation' => 'Aktiver prop-validering',
    'Validate component props based on their definitions' => 'Valider komponentprops baseret på deres definitioner',
    'Enable Cache' => 'Aktiver cache',
    'Cache component discovery for better performance' => 'Cache komponentregistrering for bedre ydeevne',
    'Cache Duration' => 'Cachevarighed',
    'How long to cache component data, in seconds (0 = until manually cleared)' => 'Hvor længe komponentdata skal caches, i sekunder (0 = indtil manuelt tømt)',
    'Enable Debug Mode' => 'Aktiver fejlsøgningstilstand',
    'Show helpful error messages in dev mode' => 'Vis nyttige fejlmeddelelser i udviklingstilstand',
    'Enable Usage Tracking' => 'Aktiver brugssporing',
    'Track component usage statistics' => 'Spor statistik for komponentbrug',
    'Enable Inheritance' => 'Aktiver arv',
    'Allow components to extend other components' => 'Tillad komponenter at udvide andre komponenter',
    'Enable Documentation' => 'Aktiver dokumentation',
    'Enable automatic documentation generation for components' => 'Aktiver automatisk dokumentationsgenerering for komponenter',
    'Allow Inline Components' => 'Tillad inline-komponenter',
    'Allow components to be defined inline in templates' => 'Tillad at komponenter defineres inline i skabeloner',

    // Settings: Paths & Files
    'Paths & Files' => 'Stier og filer',
    'Component Paths' => 'Komponentstier',
    'Paths to search for components (one per line, relative to templates folder)' => 'Stier til at søge efter komponenter (én pr. linje, relativ til templates-mappen)',
    'Default Path' => 'Standardsti',
    'Default path for components (relative to templates folder)' => 'Standardsti for komponenter (relativ til templates-mappen)',
    'Component Extension' => 'Komponentudvidelse',
    'File extension for component files' => 'Filtypenavn for komponentfiler',

    // Settings: Component Library
    'Component Library' => 'Komponentbibliotek',
    'Enable Component Library' => 'Aktiver komponentbibliotek',
    'Enable the component library UI in the Control Panel' => 'Aktiver komponentbibliotekets brugerflade i kontrolpanelet',
    'Show Component Source' => 'Vis komponentens kildekode',
    'Show component source code in the library' => 'Vis komponentens kildekode i biblioteket',
    'Enable Live Preview' => 'Aktiver live-forhåndsvisning',
    'Enable live component preview in the library' => 'Aktiver live-forhåndsvisning af komponent i biblioteket',
    'Metadata Fields' => 'Metadatafelter',
    'Custom metadata fields for components (one per line)' => 'Brugerdefinerede metadatafelter for komponenter (ét pr. linje)',

    // Settings: Interface
    'Interface' => 'Brugerflade',
    'Interface Settings' => 'Brugerflade-indstillinger',

    // Components: Index
    'Discovered Components' => 'Registrerede komponenter',
    'View Documentation' => 'Vis dokumentation',
    'No components found. Make sure your component paths are configured correctly in Settings.' => 'Ingen komponenter fundet. Sørg for, at dine komponentstier er konfigureret korrekt i indstillingerne.',

    // Components: Detail
    'Live Preview' => 'Live-forhåndsvisning',
    'Examples' => 'Eksempler',
    'Source Code' => 'Kildekode',
    'Usage Notes' => 'Brugsnoter',
    'Edit Props' => 'Rediger props',
    'Desktop' => 'Skrivebord',
    'Tablet (768px)' => 'Tablet (768px)',
    'Mobile (375px)' => 'Mobil (375px)',
    'Toggle dark mode' => 'Skift mørk tilstand',
    'Refresh preview' => 'Opdater forhåndsvisning',
    'Drag to resize' => 'Træk for at ændre størrelse',

    // Component Library (Documentation page)
    'Component Documentation' => 'Komponentdokumentation',
    'Grid View' => 'Gittervisning',
    'List View' => 'Listevisning',
    'Export Docs' => 'Eksporter dokumentation',
    'Quick Navigation' => 'Hurtignavigation',
    'Preview' => 'Forhåndsvisning',
    'Code' => 'Kode',
    'Component Preview' => 'Komponentforhåndsvisning',
    'No Components Found' => 'Ingen komponenter fundet',
    'No components have been discovered yet. Make sure your component paths are configured correctly in the settings.' => 'Der er endnu ikke registreret nogen komponenter. Sørg for, at dine komponentstier er konfigureret korrekt i indstillingerne.',

    // Utilities (Maintenance)
    'Maintenance' => 'Vedligeholdelse',
    'Component Cache' => 'Komponentcache',
    'Clear the component discovery cache to force re-discovery of all components.' => 'Tøm cachen for komponentregistrering for at fremtvinge en ny registrering af alle komponenter.',
    'Clear Component Cache' => 'Tøm komponentcache',
    'Are you sure you want to clear the component cache?' => 'Er du sikker på, at du vil tømme komponentcachen?',
    'Cache Duration:' => 'Cachevarighed:',
    'Until manually cleared' => 'Indtil manuelt tømt',
    'seconds' => 'sekunder',
    'Component caching is currently disabled. Enable it in the Features settings.' => 'Komponentcachning er i øjeblikket deaktiveret. Aktiver den i funktionsindstillingerne.',
    'Usage Statistics' => 'Brugsstatistik',
    'Clear component usage statistics and tracking data.' => 'Tøm komponentens brugsstatistik og sporingsdata.',
    'Clear Usage Statistics' => 'Tøm brugsstatistik',
    'Are you sure you want to clear all usage statistics?' => 'Er du sikker på, at du vil tømme al brugsstatistik?',
    'Usage tracking is currently disabled. Enable it in the Features settings.' => 'Brugssporing er i øjeblikket deaktiveret. Aktiver den i funktionsindstillingerne.',
    'Component Discovery' => 'Komponentregistrering',
    'Force re-discovery of all components from configured paths.' => 'Fremtving ny registrering af alle komponenter fra de konfigurerede stier.',
    'Re-discover Components' => 'Registrer komponenter igen',
    'Currently searching in:' => 'Søger i øjeblikket i:',
    'System Information' => 'Systemoplysninger',
    'Information about the Component Manager system.' => 'Oplysninger om Component Manager-systemet.',
    'Plugin Version' => 'Plugin-version',
    'Schema Version' => 'Skemaversion',
    'Components Discovered' => 'Registrerede komponenter',
    'components' => 'komponenter',
    'Cache Status' => 'Cache-status',
    'Usage Tracking' => 'Brugssporing',

    // Config overrides
    'This is being overridden by the <code>{setting}</code> setting in <code>config/{handle}.php</code>.' => 'Dette tilsidesættes af indstillingen <code>{setting}</code> i <code>config/{handle}.php</code>.',
];
