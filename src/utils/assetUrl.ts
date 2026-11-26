/**
 * Asset URL Resolver
 * Resolves static asset paths seamlessly across GitHub Pages, static hosts,
 * and WordPress theme installations (where assets are in /wp-content/themes/...).
 */
export function resolveAssetUrl(path: string): string {
  if (!path) return '';

  // If already an absolute URL (http/https/data:), return as is
  if (/^(?:https?:|\/\/|data:)/i.test(path)) {
    return path;
  }

  // Check if WordPress theme URI is injected by functions.php or header.php
  const wpThemeUri = (window as unknown as { __WP_THEME_URI__?: string }).__WP_THEME_URI__;
  if (wpThemeUri) {
    const cleanPath = path.replace(/^\.?\//, '');
    return `${wpThemeUri.replace(/\/+$/, '')}/${cleanPath}`;
  }

  return path;
}
