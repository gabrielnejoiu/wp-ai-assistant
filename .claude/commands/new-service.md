# Create New WordPress Service

Generate a new service class following the project's service provider pattern.

## Service Template

The new service should:
1. Be placed in the correct directory (Common or Pro)
2. Follow the naming convention
3. Implement proper dependency injection
4. Be registered in the ServiceContainer

## Questions to Answer

1. **Service Name**: What should the service be called?
2. **Type**: Is this a Free (Common) or Pro service?
3. **Purpose**: What functionality does this service provide?
4. **Dependencies**: What other services/classes does it need?
5. **Hooks**: What WordPress hooks will it use?

## Standard Service Structure

```php
<?php
namespace SmashBalloon\Reviews\Common\Services;

use SmashBalloon\Reviews\Common\Helpers\SomeHelper;

class MyNewService
{
    /**
     * @var SomeHelper
     */
    private $helper;

    /**
     * Constructor with dependency injection
     */
    public function __construct(SomeHelper $helper)
    {
        $this->helper = $helper;
    }

    /**
     * Register hooks and initialize
     */
    public function register(): void
    {
        add_action('init', [$this, 'init']);
        add_filter('sbr_some_filter', [$this, 'filterMethod']);
    }

    /**
     * Initialize the service
     */
    public function init(): void
    {
        // Initialization logic
    }
}
```

## Registration in ServiceContainer

```php
// In class/Common/ServiceContainer.php
$container->set(MyNewService::class, function($container) {
    return new MyNewService(
        $container->get(SomeHelper::class)
    );
});
```

## Instructions

Based on the user's requirements:
1. Create the service class file
2. Add necessary use statements
3. Implement constructor with DI
4. Add register() method with hooks
5. Add to ServiceContainer
6. Run PHPCS to verify standards

$ARGUMENTS
