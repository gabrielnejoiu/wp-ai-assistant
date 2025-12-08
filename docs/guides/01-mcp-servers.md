# MCP Servers - The Foundation of AI-Powered Development

## What are MCP Servers?

**MCP (Model Context Protocol)** is an open standard created by Anthropic that allows AI assistants like Claude to connect to external tools, data sources, and services. Think of MCP servers as "plugins" that extend Claude's capabilities beyond its training data.

### The Problem MCP Solves

Without MCP:
- Claude only knows what it was trained on (knowledge cutoff)
- Cannot access your specific documentation
- Cannot interact with external systems
- Cannot remember context between sessions

With MCP:
- ✅ Access real-time documentation
- ✅ Query databases and APIs
- ✅ Remember project context
- ✅ Use specialized tools
- ✅ Enhanced reasoning capabilities

---

## How MCP Works

```
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│   Claude Code   │────▶│   MCP Server    │────▶│  External Tool  │
│   (AI Client)   │◀────│   (Bridge)      │◀────│  (Data/API)     │
└─────────────────┘     └─────────────────┘     └─────────────────┘
```

1. **Claude Code** sends a request to the MCP server
2. **MCP Server** translates and forwards to the external tool
3. **External Tool** processes and returns data
4. **MCP Server** formats response for Claude
5. **Claude Code** uses the data to generate better responses

---

## MCP Servers in This Project

### Configured in `.claude/settings.json`:

```json
{
  "mcpServers": {
    "context7": { ... },
    "sequential-thinking": { ... },
    "filesystem": { ... },
    "memory": { ... }
  }
}
```

### 1. Context7 - Documentation Server

**What it does:** Provides up-to-date documentation for libraries, frameworks, and APIs.

**Why it matters for WordPress:**
- Access latest WordPress function documentation
- PHP 8.x features and best practices
- Third-party library docs (React, etc.)

**Example usage:**
```
You: "How do I use wp_enqueue_script with dependencies?"
Claude (via context7): [Fetches latest WordPress docs and provides accurate, current example]
```

**Installation:**
```bash
npx -y @upstash/context7-mcp@latest
```

### 2. Sequential Thinking - Reasoning Server

**What it does:** Enables step-by-step reasoning for complex problems.

**Why it matters:**
- Better architectural decisions
- More thorough debugging
- Clearer problem decomposition

**Example usage:**
```
You: "I need to implement a caching system for API responses"
Claude (via sequential-thinking):
  Step 1: Analyze current data flow
  Step 2: Identify cache invalidation triggers
  Step 3: Choose caching strategy (transients vs object cache)
  Step 4: Design implementation
  [Produces well-reasoned solution]
```

**Installation:**
```bash
npx -y @modelcontextprotocol/server-sequential-thinking
```

### 3. Filesystem - File Operations Server

**What it does:** Provides structured file operations within project scope.

**Why it matters:**
- Safer file operations
- Scoped to project directory (security)
- Better file manipulation capabilities

**Configuration:**
```json
{
  "command": "npx",
  "args": [
    "-y",
    "@modelcontextprotocol/server-filesystem",
    "/path/to/your/project"  // Scope limitation
  ]
}
```

### 4. Memory - Persistent Context Server

**What it does:** Remembers information across sessions.

**Why it matters:**
- Project decisions are remembered
- Coding preferences persist
- Architecture context maintained

**Example usage:**
```
Session 1: "Remember that we're using the Service Provider pattern"
Session 2: Claude automatically considers Service Provider pattern

Session 1: "Our API rate limit is 100 requests/minute"
Session 2: Claude factors this into implementation suggestions
```

---

## Additional Recommended MCP Servers

### For QA and Testing

#### Playwright MCP (Browser Automation)
```json
{
  "playwright": {
    "command": "npx",
    "args": ["-y", "@anthropic/mcp-playwright"]
  }
}
```
**Use case:** Automated UI testing, screenshot comparisons, E2E testing

#### Puppeteer MCP
```json
{
  "puppeteer": {
    "command": "npx",
    "args": ["-y", "@anthropic/mcp-puppeteer"]
  }
}
```
**Use case:** Headless browser testing, web scraping for testing

### For Development

#### GitHub MCP
```json
{
  "github": {
    "command": "npx",
    "args": ["-y", "@modelcontextprotocol/server-github"],
    "env": {
      "GITHUB_TOKEN": "your-token"
    }
  }
}
```
**Use case:** PR management, issue tracking, code review automation

#### PostgreSQL/MySQL MCP
```json
{
  "database": {
    "command": "npx",
    "args": ["-y", "@modelcontextprotocol/server-postgres"],
    "env": {
      "DATABASE_URL": "postgresql://..."
    }
  }
}
```
**Use case:** Database queries, schema analysis, data debugging

#### Fetch MCP (HTTP Requests)
```json
{
  "fetch": {
    "command": "npx",
    "args": ["-y", "@modelcontextprotocol/server-fetch"]
  }
}
```
**Use case:** API testing, webhook debugging, external service integration

### For WordPress Specifically

#### WP-CLI Integration (Custom)
You can create a custom MCP server for WP-CLI commands:

```json
{
  "wp-cli": {
    "command": "node",
    "args": ["/path/to/wp-cli-mcp-server.js"]
  }
}
```
**Use case:** Direct WordPress management, database operations, plugin management

---

## Setting Up MCP Servers

### Step 1: Configure in settings.json

Location: `.claude/settings.json`

```json
{
  "mcpServers": {
    "server-name": {
      "command": "npx",
      "args": ["-y", "package-name"],
      "env": {
        "API_KEY": "your-key"  // Optional environment variables
      },
      "description": "What this server does"
    }
  }
}
```

### Step 2: Restart Claude Code

After modifying settings.json:
```bash
# Exit Claude Code
Ctrl+C or type 'exit'

# Restart
claude
```

### Step 3: Verify Connection

```bash
# In Claude Code, ask:
"What MCP servers are currently connected?"
```

---

## MCP Best Practices

### 1. Start Minimal
Don't add all servers at once. Start with:
- context7 (documentation)
- sequential-thinking (reasoning)
- memory (context persistence)

Add more as needed.

### 2. Scope Appropriately
Always limit filesystem access:
```json
{
  "filesystem": {
    "args": ["-y", "@modelcontextprotocol/server-filesystem", "/specific/project/path"]
  }
}
```

### 3. Secure Credentials
Never commit API keys to git:
```bash
# Use environment variables
export GITHUB_TOKEN="your-token"
```

Or use `.env` files (gitignored).

### 4. Monitor Performance
Some MCP servers add latency. If responses are slow:
- Disable unused servers
- Check server logs for errors
- Consider server-side caching

---

## Troubleshooting MCP

### Server Not Connecting

1. **Check installation:**
   ```bash
   npx -y @upstash/context7-mcp@latest --version
   ```

2. **Check Node.js version:**
   ```bash
   node --version  # Should be 18+
   ```

3. **Check logs:**
   ```bash
   # Claude Code shows MCP errors in startup output
   ```

### Server Timeout

Increase timeout in settings:
```json
{
  "mcpServers": {
    "slow-server": {
      "command": "npx",
      "args": [...],
      "timeout": 30000  // 30 seconds
    }
  }
}
```

### Memory Issues

If using memory server and it's growing too large:
```bash
# Clear memory store
rm -rf ~/.claude/memory-store/
```

---

## Creating Custom MCP Servers

For WordPress-specific needs, you can create custom MCP servers:

```javascript
// wp-security-mcp.js
const { Server } = require('@modelcontextprotocol/sdk/server');

const server = new Server({
  name: 'wp-security',
  version: '1.0.0'
});

server.addTool({
  name: 'check_wp_security',
  description: 'Check WordPress code for security issues',
  inputSchema: {
    type: 'object',
    properties: {
      code: { type: 'string' }
    }
  },
  handler: async ({ code }) => {
    // Run security checks
    return { issues: [...] };
  }
});

server.listen();
```

---

## Resources

- [MCP Specification](https://modelcontextprotocol.io/)
- [Official MCP Servers](https://github.com/modelcontextprotocol/servers)
- [Claude Code Documentation](https://docs.anthropic.com/claude-code)
- [Building Custom MCP Servers](https://modelcontextprotocol.io/docs/building-servers)
