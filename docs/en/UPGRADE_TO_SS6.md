# Upgrading to Silverstripe CMS 6

## Requirements

### ⚠️ BREAKING CHANGE: Dependency constraints

- Require `silverstripe/framework: ^6` (newly explicit).
- Change `dnadesign/silverstripe-elemental` from `*` to `^6.2`.
- Update your project's `composer.json` to a Silverstripe CMS 6 / Elemental 6.2+ stack before installing this version. SS5 projects can no longer install it.

**🚨 CRITICAL REVIEW REQUIRED: `require-dev` is empty, but the `lint` and `lint-clean` scripts call `vendor/bin/phpcs`/`phpcbf`, and the tests extend `SapphireTest`. Add the dev dependencies (e.g. `silverstripe/recipe-testing`/PHPUnit, `squizlabs/php_codesniffer`) back, or these scripts and tests will not run.**

**🚨 CRITICAL REVIEW REQUIRED: `extra.branch-alias` is still `dev-master: 2.0.x-dev`. A major-version bump for SS6 compatibility is not reflected. Confirm the intended release version/branch alias before tagging.**

## API changes

### ⚠️ BREAKING CHANGE: `$description` renamed to `$class_description`

`ElementCountDown::$description` is now `$class_description`. Update any subclass or YAML/config override:

```php
// Before
private static $description = '...';
// After
private static $class_description = '...';
```

### ⚠️ BREAKING CHANGE: `validate()` return type

`ElementCountDown::validate()` now declares `: ValidationResult`. Subclasses or decorators overriding it must add the same return type.

### ⚠️ BREAKING CHANGE: Extension hook `init()` → `onInit()`

`LeftAndMainExtension::init()` is now `onInit()`. If you extend this class or call `init()` on it, rename accordingly. The CSS requirement (`icons/icons.css`) is unchanged.

## Namespace changes

Update imports in your own code and tests:

| SS5 | SS6 |
| --- | --- |
| `SilverStripe\ORM\ValidationResult` | `SilverStripe\Core\Validation\ValidationResult` |
| `SilverStripe\View\ArrayData` | `SilverStripe\Model\ArrayData` |

## Housekeeping

- `.gitignore` now ignores `.agents/`.
- `composer.json` was reformatted (2-space indent); no functional effect.
- `docs/en/FINAL_REVIEW.md` was added.

**🚨 CRITICAL REVIEW REQUIRED: The only code changes are the ones above. Templates, front-end assets (`client/dist`, `thirdparty`) and `DBDatetime` usage were not touched. Manually test the countdown in the CMS and on the front end, since SS6 behaviour changes there are unverified.**
