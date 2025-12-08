# Screencast 04: The 5-Phase AI Workflow

**Duration:** ~10 minutes
**Difficulty:** Intermediate
**Prerequisites:** Claude Code Setup (Screencast 01)

## Overview

This screencast demonstrates the complete 5-phase AI-assisted development workflow: Analyze, Plan, Implement, QA, and PR.

## Outline

1. Introduction (0:00 - 0:45)
2. Phase 1: Analyze (0:45 - 2:30)
3. Phase 2: Plan (2:30 - 4:00)
4. Phase 3: Implement (4:00 - 6:00)
5. Phase 4: QA (6:00 - 8:00)
6. Phase 5: PR (8:00 - 9:30)
7. Summary (9:30 - 10:00)

## Script

### Introduction

"Welcome back. In this screencast, I'll walk through our complete 5-phase AI development workflow.

This process is what separates good AI-assisted development from great. It's how we achieve 2-3x velocity while maintaining code quality.

The phases are:
1. Analyze - understand the task
2. Plan - design the solution
3. Implement - write the code
4. QA - validate everything
5. PR - submit for review

Let's see it in action with a real feature."

### Phase 1: Analyze

"Let's say we need to add a new feature: conversation export.

First, we analyze. I'll ask Claude to understand the context:"

```
I need to implement a conversation export feature. Before we start:
1. Search the codebase for existing export functionality
2. Identify files that will be affected
3. Find the conversation storage pattern
4. List security considerations
```

[Wait for Claude's response]

"See how Claude explores the codebase? It found:
- Conversations are stored in the wpai_conversations table
- The AI Handler class manages conversation history
- We'll need to add an AJAX endpoint and UI button

This analysis saves us from stumbling through the code ourselves."

### Phase 2: Plan

"Now we plan. I'll ask Claude to create an implementation strategy:"

```
Based on your analysis, create an implementation plan:
1. List all files to create/modify
2. Define the order of changes
3. Identify dependencies between changes
4. Note security requirements
5. Suggest test scenarios
```

[Wait for response]

"Claude gives us a structured plan:
- Add export_conversations method to WPAI_Ajax
- Add UI button to chat widget
- Create export format (JSON/CSV)
- Security: nonce verification, capability checks

This is our roadmap. Notice the order of operations - Claude understands dependencies."

### Phase 3: Implement

"Now we implement, following the plan:

```
Implement the conversation export feature following:
1. The plan we created
2. Existing patterns in class-wpai-ajax.php
3. WordPress security best practices

Start with the AJAX handler.
```

[Claude generates code]

"Look at the generated code - it includes:
- Nonce verification
- Capability checks
- Proper sanitization
- Error handling

All because our CLAUDE.md specifies these requirements. The AI learned our patterns."

[Continue implementation]

```
Now implement the JavaScript to trigger the export from the chat widget.
```

[Claude generates frontend code]

"Claude maintains consistency with the existing codebase. It uses the same patterns, naming conventions, and WordPress APIs."

### Phase 4: QA

"Before we even think about a PR, we run QA:

```
/qa admin/class-wpai-ajax.php admin/js/chat-widget.js
```

[Wait for QA results]

"The QA agent checks:
- PHPCS compliance
- Security issues
- Logic problems
- Edge cases

If there are issues:"

```
/security-review admin/class-wpai-ajax.php
```

[Wait for security review]

"Fix any issues found:

```
Apply the fixes from the security review.
```

Then re-run QA until clean. This catches issues BEFORE human review."

### Phase 5: PR

"Finally, we prepare the PR:

```
/pre-commit
```

[Pre-commit runs]

"All green. Now generate the PR description:

```
Generate a PR description for the conversation export feature.
Include summary, security considerations, and test plan.
```

[Claude generates PR description]

"This PR description explains what, why, and how to test. The reviewer has everything they need.

Create the commit and PR:"

```bash
git add .
git commit -m "feat(chat): add conversation export functionality"
git push origin feature/conversation-export
gh pr create --title "Add conversation export" --body "..."
```

"Done. A complete feature, implemented with AI assistance, QA'd, and ready for review."

### Summary

"Let's recap the 5-phase workflow:

1. **Analyze**: Understand context before writing code
2. **Plan**: Design the solution, identify risks
3. **Implement**: Generate code following patterns
4. **QA**: Validate with AI agents before human review
5. **PR**: Submit with complete documentation

This workflow is why AI-assisted PRs pass first-time review at 80%+ rate.

Next screencast, we'll deep-dive into the QA agent.

Thanks for watching!"

## Key Takeaways

1. Always analyze before implementing
2. Let AI explore and plan
3. Implement iteratively, not all at once
4. QA catches issues before humans see them
5. Complete documentation in PRs

## Demo Commands Summary

```
# Phase 1: Analyze
"Analyze the codebase for [feature]"

# Phase 2: Plan
"Create implementation plan for [feature]"

# Phase 3: Implement
"Implement [component] following [pattern]"

# Phase 4: QA
/qa [files]
/security-review [files]

# Phase 5: PR
/pre-commit
"Generate PR description"
```

## Resources

- [AI Workflow Guide](../guides/03-ai-workflow.md)
- [QA Agent](../agents/qa-agent.md)
- [PR Workflow](../workflows/pr-workflow.md)
