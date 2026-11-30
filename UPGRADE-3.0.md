# Upgrade from 2.x to 3.0

3.0 renames every identifier that carried `MVincent`, to match the other `mathis-vincent/*` bundles.
The Composer package name (`mathis-vincent/symfony-ui-kit`) and the behaviour do not change.

| What | 2.x | 3.0 |
|------|-----|-----|
| PHP namespace | `MVincent\UiKitBundle\` | `MathisVincent\UiKitBundle\` |
| Bundle class | `MVincent\UiKitBundle\MVincentUiKitBundle` | `MathisVincent\UiKitBundle\UiKitBundle` |
| Twig namespace | `@MVincentUiKit/...` | `@UiKit/...` |
| Config key / file | `mvincent_ui_kit:` in `config/packages/mvincent_ui_kit.yaml` | `ui_kit:` in `config/packages/ui_kit.yaml` |
| Twig global | `mvincent_ui_kit.*` | `ui_kit.*` |
| Container parameters | `mvincent_ui_kit.*` | `ui_kit.*` |
| Published assets | `public/bundles/mvincentuikit/` | `public/bundles/uikit/` |
| npm entrypoint | `@mvincent/ui-kit` | `@mathis-vincent/ui-kit` |

## Steps

1. `config/bundles.php`: replace `MVincent\UiKitBundle\MVincentUiKitBundle::class` with `MathisVincent\UiKitBundle\UiKitBundle::class`.
2. Rename `config/packages/mvincent_ui_kit.yaml` to `ui_kit.yaml` and its root key to `ui_kit:`. If you set `asset_path: 'bundles/mvincentuikit'`, change it to `bundles/uikit` (or remove it: that is the default).
3. Replace in your code (`src/`, `templates/`, `assets/`, `package.json`, `webpack.config.js`):

   ```bash
   grep -rlE 'MVincent|mvincent' src templates assets config package.json webpack.config.js | xargs sed -i \
     -e 's/MVincentUiKitBundle/UiKitBundle/g' \
     -e 's/MVincent\\/MathisVincent\\/g' \
     -e 's/@MVincentUiKit/@UiKit/g' \
     -e 's/mvincent_ui_kit/ui_kit/g' \
     -e 's/mvincentuikit/uikit/g' \
     -e 's#@mvincent/ui-kit#@mathis-vincent/ui-kit#g'
   ```

4. Clear the cache (`bin/console cache:clear`), republish the assets and reinstall the JS package: `bin/console assets:install`, then `npm install`, then rebuild.
   You can delete the old `public/bundles/mvincentuikit/` folder.
