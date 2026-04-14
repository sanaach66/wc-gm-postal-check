# Contributing to Postal Check for WooCommerce

Thank you for your interest in contributing to Postal Check for WooCommerce! This document provides guidelines and information for contributors.

## 🤝 How to Contribute

### Reporting Bugs

Before creating a bug report, please check:

1. [Existing issues](https://github.com/yourusername/postal-check-for-woocommerce/issues) to avoid duplicates
2. [FAQ](README.md#frequently-asked-questions) for common solutions
3. [Latest version](https://github.com/yourusername/postal-check-for-woocommerce/releases) for bug fixes

When creating a bug report, please include:

- **Environment**: WordPress, WooCommerce, and PHP versions
- **Theme**: Active theme and any child theme
- **Plugins**: Other active plugins that might conflict
- **Steps to Reproduce**: Detailed steps to reproduce the issue
- **Expected Behavior**: What you expected to happen
- **Actual Behavior**: What actually happened
- **Screenshots**: If applicable, screenshots or screen recordings
- **Error Logs**: Relevant error messages from debug.log

### Suggesting Features

We welcome feature suggestions! Please:

1. Check [existing issues](https://github.com/yourusername/postal-check-for-woocommerce/issues) for similar requests
2. Use the "enhancement" label when creating new feature requests
3. Provide a clear description of the feature and its use case
4. Explain why this feature would be valuable to users

### Submitting Pull Requests

#### Prerequisites

- Familiarity with WordPress plugin development
- Understanding of WooCommerce hooks and filters
- Knowledge of PHP, JavaScript, and CSS
- Git and GitHub basics

#### Development Setup

1. **Fork the repository**
   ```bash
   # Fork on GitHub, then clone your fork
   git clone https://github.com/YOUR_USERNAME/postal-check-for-woocommerce.git
   cd postal-check-for-woocommerce
   ```

2. **Set up upstream remote**
   ```bash
   git remote add upstream https://github.com/yourusername/postal-check-for-woocommerce.git
   ```

3. **Create a feature branch**
   ```bash
   git checkout -b feature/your-feature-name
   ```

4. **Set up local development environment**
   - Install WordPress locally (using [Local](https://localwp.com/), [XAMPP](https://www.apachefriends.org/), or similar)
   - Install and activate WooCommerce
   - Clone your fork into `/wp-content/plugins/`
   - Activate the plugin

#### Code Standards

Follow these coding standards:

**PHP**
- Follow [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/)
- Use tabs for indentation
- No trailing whitespace
- Proper documentation blocks for functions and classes
- Sanitize all user input
- Escape all output

**JavaScript**
- Follow [WordPress JavaScript Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/javascript/)
- Use vanilla JavaScript (no jQuery unless necessary)
- Proper error handling
- Comment complex logic

**CSS**
- Follow [WordPress CSS Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/css/)
- Use hyphens for class names
- Mobile-first responsive design
- Minimal, clean styling

#### Pull Request Guidelines

1. **Small, focused changes**
   - One feature or bug fix per PR
   - Keep PRs as small as possible
   - Large features should be broken into multiple PRs

2. **Testing**
   - Test your changes thoroughly
   - Test with different themes
   - Test with different WooCommerce versions
   - Test both frontend and admin functionality

3. **Documentation**
   - Update relevant documentation
   - Add inline comments for complex code
   - Update README.md if adding new features

4. **Commit Messages**
   - Use clear, descriptive commit messages
   - Format: `type(scope): description`
   - Types: `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`
   - Examples:
     ```
     feat(admin): add bulk import functionality
     fix(validation): handle empty postal codes properly
     docs(readme): update installation instructions
     ```

5. **Pull Request Template**
   ```markdown
   ## Description
   Brief description of changes

   ## Type of Change
   - [ ] Bug fix
   - [ ] New feature
   - [ ] Breaking change
   - [ ] Documentation update

   ## Testing
   - [ ] Tested with latest WordPress
   - [ ] Tested with latest WooCommerce
   - [ ] Tested with multiple themes
   - [ ] Tested admin functionality
   - [ ] Tested frontend functionality

   ## Checklist
   - [ ] Code follows WordPress coding standards
   - [ ] Self-review completed
   - [ ] Documentation updated
   - [ ] No breaking changes (or clearly documented)
   ```

## 🏗️ Development Workflow

### 1. Setup Development Environment

```bash
# Clone your fork
git clone https://github.com/YOUR_USERNAME/postal-check-for-woocommerce.git
cd postal-check-for-woocommerce

# Add upstream
git remote add upstream https://github.com/yourusername/postal-check-for-woocommerce.git

# Create feature branch
git checkout -b feature/your-feature-name
```

### 2. Make Changes

- Follow coding standards
- Test thoroughly
- Update documentation

### 3. Submit Changes

```bash
# Stage changes
git add .

# Commit changes
git commit -m "feat(scope): add your feature"

# Push to your fork
git push origin feature/your-feature-name
```

### 4. Create Pull Request

- Go to your fork on GitHub
- Click "New Pull Request"
- Fill out the PR template
- Wait for review

## 🧪 Testing Guidelines

### Manual Testing Checklist

**Admin Panel**
- [ ] Page loads without errors
- [ ] Can add single postal codes
- [ ] Can remove postal codes
- [ ] Bulk import works correctly
- [ ] Export functionality works
- [ ] AJAX requests complete successfully
- [ ] Error messages display correctly
- [ ] Success messages display correctly

**Frontend (Cart Page)**
- [ ] Postal code input field displays
- [ ] Validation works for valid codes
- [ ] Validation works for invalid codes
- [ ] Empty input validation works
- [ ] Checkout button enables/disables correctly
- [ ] Messages display correctly
- [ ] Responsive design works

**Integration**
- [ ] Works with different themes
- [ ] Works with WooCommerce variations
- [ ] No JavaScript errors in console
- [ ] No PHP errors in debug.log
- [ ] Session storage works correctly

### Automated Testing

If you add automated tests:

```bash
# Run PHP tests
./vendor/bin/phpunit

# Run JavaScript tests (if applicable)
npm test

# Run code standards check
./vendor/bin/phpcs --standard=WordPress .
```

## 📝 Documentation

### Code Documentation

Add PHPDoc blocks for all functions and classes:

```php
/**
 * Validates a postal code against allowed codes
 *
 * @since 1.1.0
 * @param string $postal_code The postal code to validate
 * @return bool True if valid, false otherwise
 */
private function validate_postal_code($postal_code) {
    // Function implementation
}
```

### README Updates

When adding new features:

1. Update the Features section
2. Add new screenshots if applicable
3. Update installation instructions if needed
4. Update configuration documentation
5. Update changelog

## 🏷️ Labels and Milestones

### Issue Labels

- `bug` - Bug reports
- `enhancement` - Feature requests
- `documentation` - Documentation improvements
- `good first issue` - Good for newcomers
- `help wanted` - Community help needed
- `priority/high` - High priority issues
- `priority/medium` - Medium priority issues
- `priority/low` - Low priority issues

### Milestones

- `v1.2.0` - Next minor release
- `v1.1.1` - Next patch release
- `Future` - Future releases

## 🎯 Release Process

### Version Bumping

Follow [Semantic Versioning](https://semver.org/):

- **MAJOR**: Breaking changes
- **MINOR**: New features (backward compatible)
- **PATCH**: Bug fixes (backward compatible)

### Release Checklist

1. Update version in `postal-check.php`
2. Update `README.md` changelog
3. Update `readme.txt` changelog
4. Test thoroughly
5. Create GitHub release
6. Update WordPress.org repository (if applicable)

## 📞 Getting Help

### For Contributors

- **GitHub Issues**: For bug reports and feature requests
- **Discussions**: For general questions and ideas
- **Email**: For security issues (security@yourdomain.com)

### For Users

- **WordPress.org Support Forum**: For user support
- **Documentation**: [GitHub Wiki](https://github.com/yourusername/postal-check-for-woocommerce/wiki)
- **FAQ**: Check [README.md](README.md#frequently-asked-questions)

## 🏆 Recognition

Contributors will be recognized in:

- README.md contributors section
- Release notes
- Plugin credits (in admin panel)
- GitHub contributors list

## 📋 Code of Conduct

Please be respectful and professional in all interactions:

- Be welcoming to newcomers
- Be constructive in feedback
- Be patient with questions
- Focus on what is best for the community
- Show empathy towards other community members

## 🔐 Security

If you find a security vulnerability:

1. **Do not** open a public issue
2. Email: security@yourdomain.com
3. Include details about the vulnerability
4. We'll respond within 48 hours
5. We'll credit you in the security advisory

---

Thank you for contributing to Postal Check for WooCommerce! Your contributions help make this plugin better for everyone. 🚀
