# Real-World AI Development Examples

## Example 1: Adding a New Review Source Integration

### The Task
Add TripAdvisor as a new review source to the SB Reviews plugin.

### AI-Assisted Development Session

#### Phase 1: Discovery

```
You: "I need to add TripAdvisor as a new review source.
     Analyze the codebase to understand:
     1. How existing integrations are structured
     2. What pattern to follow
     3. What files I'll need to create"

Claude: Based on my analysis of the codebase:

## Existing Integration Pattern

Found in `class/Common/Integrations/`:
- Each provider has: Provider class + API handler
- Pattern: GoogleProvider.php, GoogleAPI.php

## Files to Create
1. `class/Common/Integrations/TripAdvisor/TripAdvisorProvider.php`
2. `class/Common/Integrations/TripAdvisor/TripAdvisorAPI.php`

## Files to Modify
1. `class/Common/ServiceContainer.php` - Register provider
2. `templates/admin/sources.php` - Add TripAdvisor option

## Security Considerations
- API key storage (use WordPress options with encryption)
- Output escaping for review content
- Rate limiting for API calls
```

#### Phase 2: Design

```
You: "Design the TripAdvisor integration following the Google pattern"

Claude: ## TripAdvisor Integration Design

### TripAdvisorAPI.php
```php
namespace SmashBalloon\Reviews\Common\Integrations\TripAdvisor;

class TripAdvisorAPI
{
    private string $api_key;
    private string $base_url = 'https://api.tripadvisor.com/v1/';

    public function __construct(string $api_key)
    {
        $this->api_key = $api_key;
    }

    public function get_reviews(string $location_id, int $limit = 10): array
    public function get_location(string $location_id): array
    public function search_locations(string $query): array

    private function make_request(string $endpoint, array $params = []): array
}
```

### TripAdvisorProvider.php
```php
namespace SmashBalloon\Reviews\Common\Integrations\TripAdvisor;

class TripAdvisorProvider extends BaseProvider
{
    public function get_source_type(): string { return 'tripadvisor'; }
    public function connect(array $credentials): bool
    public function fetch_reviews(array $options): array
    public function disconnect(): bool
}
```
```

#### Phase 3: Implementation

```
You: "Implement TripAdvisorAPI.php following the GoogleAPI pattern"

Claude: [Generates full implementation]

You: "Review this code for security issues before we continue"

Claude: ## Security Review

### Issues Found
1. Line 45: API key logged in debug mode - REMOVE
2. Line 67: Response not validated before use - ADD validation

### Fixed Code
[Provides corrected code]

You: "Apply fixes and implement TripAdvisorProvider.php"

Claude: [Generates provider with fixes applied]
```

#### Phase 4: QA

```
You: "/qa class/Common/Integrations/TripAdvisor/"

Claude: ## QA Report

### PHPCS: PASS
### PHPStan: PASS

### Logic Review
✅ API error handling comprehensive
✅ Rate limiting implemented
⚠️ Missing: Retry logic for timeout errors

### Security Review
✅ API key not exposed
✅ Output properly escaped
✅ Nonce verification in admin

### Test Scenarios
- [ ] Connect with valid API key
- [ ] Handle invalid API key
- [ ] Fetch reviews successfully
- [ ] Handle API timeout
- [ ] Handle rate limit exceeded
```

#### Phase 5: PR

```
You: "Generate PR description for TripAdvisor integration"

Claude: ## Summary
Adds TripAdvisor as a new review source, allowing users to display
TripAdvisor reviews in their feeds.

## Changes
- `class/Common/Integrations/TripAdvisor/TripAdvisorAPI.php` (new)
- `class/Common/Integrations/TripAdvisor/TripAdvisorProvider.php` (new)
- `class/Common/ServiceContainer.php` (modified)
- `templates/admin/sources.php` (modified)

## Security
- API keys stored encrypted in WordPress options
- All user input sanitized
- All output escaped
- Rate limiting prevents API abuse

## Test Plan
- [ ] Connect TripAdvisor account
- [ ] Fetch and display reviews
- [ ] Handle connection errors gracefully
- [ ] Verify no XSS in review content
```

### Result
- PR approved on first submission
- No security issues found
- Implementation matched existing patterns

---

## Example 2: Fixing a Security Vulnerability

### The Task
Fix reported XSS vulnerability in feed output.

### AI-Assisted Session

```
You: "/security-review templates/frontend/feed.php"

Claude: ## Security Audit: feed.php

**Risk Level:** HIGH

### Critical Vulnerabilities

| ID | Type | Location | Description | Fix |
|----|------|----------|-------------|-----|
| SEC-001 | XSS | line:45 | Review author unescaped | esc_html() |
| SEC-002 | XSS | line:52 | Review URL unescaped | esc_url() |
| SEC-003 | XSS | line:67 | Custom HTML in data attr | esc_attr() |

### Code Fixes

```php
// Line 45 - Before
<span class="author"><?php echo $review['author']; ?></span>

// Line 45 - After
<span class="author"><?php echo esc_html($review['author']); ?></span>

// Line 52 - Before
<a href="<?php echo $review['url']; ?>">

// Line 52 - After
<a href="<?php echo esc_url($review['url']); ?>">
```

You: "Apply all security fixes"

Claude: [Applies fixes]

You: "/security-review templates/frontend/feed.php"

Claude: ## Security Audit: feed.php

**Risk Level:** PASS

All outputs now properly escaped. No vulnerabilities found.
```

### Result
- Vulnerability fixed in 10 minutes
- Complete audit ensured no other issues
- PR passed security review

---

## Example 3: Performance Optimization

### The Task
Optimize slow feed loading (reported 3+ second load times).

### AI-Assisted Session

```
You: "The feed is loading slowly (3+ seconds). Analyze
     class/Common/Services/FeedRenderer.php for performance issues"

Claude: ## Performance Analysis: FeedRenderer.php

### Issues Found

1. **N+1 Query Problem** - Line 78-95
   - Querying database for each review
   - 50 reviews = 51 queries
   - Impact: ~1.5 seconds

2. **Missing Cache** - Line 120
   - API called on every page load
   - Impact: ~1 second

3. **Heavy Processing** - Line 145
   - Date formatting in loop
   - Impact: ~0.3 seconds

### Optimizations

**Fix 1: Batch Query**
```php
// Before
foreach ($reviews as $review) {
    $meta = get_post_meta($review['id'], 'sbr_meta', true);
}

// After
$all_meta = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT post_id, meta_value FROM {$wpdb->postmeta}
         WHERE meta_key = 'sbr_meta' AND post_id IN (" .
         implode(',', array_fill(0, count($review_ids), '%d')) . ")",
        ...$review_ids
    ),
    OBJECT_K
);
```

**Fix 2: Add Transient Cache**
```php
$cache_key = 'sbr_feed_' . md5(serialize($feed_options));
$cached = get_transient($cache_key);

if ($cached !== false) {
    return $cached;
}

// ... fetch data ...

set_transient($cache_key, $data, HOUR_IN_SECONDS);
```

You: "Apply optimizations and verify security"

Claude: [Applies fixes with security review]

You: "What's the expected performance improvement?"

Claude: ## Performance Projection

| Before | After | Improvement |
|--------|-------|-------------|
| 51 queries | 2 queries | 96% reduction |
| No cache | 1hr cache | 90% cache hit |
| 3.2s load | ~0.4s load | 87% faster |
```

### Result
- Load time reduced from 3.2s to 0.4s
- 87% performance improvement
- No security issues introduced

---

## Example 4: Debugging Complex Issue

### The Task
Users report feeds randomly showing "No reviews found" even when reviews exist.

### AI-Assisted Session

```
You: "/debug Feed intermittently shows 'No reviews found' even
     when reviews exist in database"

Claude: ## Debug Investigation

### Hypothesis 1: Race Condition
Cache invalidation happening during page load.

Tested: Added logging to cache operations
Result: Confirmed - cache cleared mid-request in some cases

Evidence:
```
[2024-01-15 10:23:45] Cache check: HIT (150 reviews)
[2024-01-15 10:23:45] Cache clear triggered by cron
[2024-01-15 10:23:46] Render: 0 reviews (cache miss, API rate limited)
```

### Root Cause
The cron job clearing cache runs every hour, but when it runs
during a page load, the cache is empty and the API call fails
due to rate limiting.

### Solution
```php
// Add lock during render
public function render_feed($options) {
    $lock_key = 'sbr_render_lock_' . $feed_id;

    // Prevent cache clear during render
    set_transient($lock_key, true, 30);

    $data = $this->get_cached_data();

    delete_transient($lock_key);

    return $data;
}

// In cache clear function
public function clear_cache() {
    // Skip if render in progress
    if (get_transient('sbr_render_lock_' . $feed_id)) {
        wp_schedule_single_event(time() + 60, 'sbr_delayed_clear');
        return;
    }
    // ... clear cache
}
```

You: "Apply this fix"

Claude: [Implements fix]

You: "/qa class/Common/Services/CacheManager.php"

Claude: ## QA Report

✅ Fix applied correctly
✅ Lock mechanism working
✅ No new security issues
✅ Edge case: lock expiration handled
```

### Result
- Intermittent issue fixed
- Root cause clearly identified
- Prevention mechanism added

---

## Key Takeaways

### What Makes AI Development Effective

1. **Systematic Process**: Follow the phases (Discovery → Design → Implement → Validate → Ship)

2. **Context is Key**: Always provide existing patterns and constraints

3. **Incremental Validation**: Review security after each component

4. **AI as Reviewer**: Use AI to catch issues before human review

5. **Learn from Results**: Track what worked, update prompts

### Metrics from Examples

| Example | Time with AI | Estimated without AI | PR Revisions |
|---------|--------------|---------------------|--------------|
| New Integration | 2 hours | 6 hours | 0 |
| Security Fix | 10 min | 1 hour | 0 |
| Performance | 1 hour | 4 hours | 0 |
| Debug | 30 min | 3 hours | 0 |

**Average velocity improvement: 3x**
