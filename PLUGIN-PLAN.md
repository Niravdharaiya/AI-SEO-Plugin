# AI SEO Content Generator Plugin Plan

## Overview
This plan describes the structure and implementation steps for a WordPress plugin that generates SEO-friendly content using AI. The plugin will support post types, custom post types, and provide a meta box in the editor for AI-assisted generation of title, description, excerpt, and other fields.

## Goals
- Provide AI-powered generation for WordPress post content and metadata.
- Support custom post types and standard posts.
- Allow manual generation via a meta box and automatic generation on save.
- Store settings for API credentials, prompt templates, and enabled post types.
- Maintain editable fields so users can review and approve generated content.

## Project Structure
- `ai-seo-content-generator.php` — Main plugin bootstrap file.
- `PLUGIN-PLAN.md` — Professional implementation plan.
- `admin/class-admin.php` — Admin interface and metabox rendering.
- `includes/class-settings.php` — Settings registration and storage.
- `includes/class-ai-api.php` — AI service integration.
- `includes/class-post-handler.php` — Post save and metadata processing.
- `assets/css/admin-style.css` — Admin styling.
- `assets/js/admin.js` — JavaScript for Ajax requests.

## Implementation Steps

### 1. Create plugin skeleton
1. Add the main plugin file with WordPress plugin header.
2. Use `register_activation_hook` and `register_deactivation_hook` for setup and cleanup tasks.
3. Load required files from `admin/` and `includes/` directories.

### 2. Build settings management
1. Create a settings page under the WordPress Settings menu.
2. Add fields for:
   - AI API Key
   - Default prompt templates
   - Enabled post types
   - Language and SEO settings
3. Save settings in the WordPress options table.

### 3. Add the admin UI
1. Create a metabox for supported post edit screens.
2. Display buttons such as `Generate with AI`, `Regenerate`, and `Reset`.
3. Show generated title, description, excerpt, keywords, and custom tab content.
4. Use AJAX to request AI generation without reloading the editor.

### 4. Integrate AI API
1. Implement a class for calling the AI provider.
2. Send a prompt containing post type, post title, post content, and SEO goals.
3. Parse the AI response into structured values.
4. Handle errors and validation gracefully.

### 5. Save generated metadata
1. Use `save_post` hook to store generated fields as post meta.
2. Ensure sanitization and escaping for all generated values.
3. Allow manual override by the user at any time.

### 6. Add SEO-friendly rules
1. Generate titles within 50-60 characters.
2. Generate meta descriptions within 150-160 characters.
3. Suggest keywords and tags based on content.
4. Provide language support and prompt customization.

### 7. Test and refine
1. Verify the plugin works for standard posts and custom post types.
2. Confirm UI behavior in the block editor and classic editor.
3. Test API error conditions, rate limiting, and invalid credentials.
4. Validate that generated content is saved and can be edited.

## Success Criteria
- The plugin installs and activates without errors.
- Admin users can configure the AI API and enable post types.
- The post editor shows a working AI generation meta box.
- Generated title, description, and excerpt are saved correctly.
- The plugin is stable and responsive for content creation workflows.

## Next Action
After reviewing this plan, the next step is to implement the plugin classes and admin UI according to the structure above.
