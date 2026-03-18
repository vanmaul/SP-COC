# Contributing to OCMS

Thank you for considering contributing to OCMS! This document outlines the process and guidelines.

## 🤝 How to Contribute

### Reporting Bugs
1. Check if the bug is already reported in Issues
2. Create a new issue with:
   - Clear title and description
   - Steps to reproduce
   - Expected vs actual behavior
   - Screenshots (if applicable)
   - Environment details (PHP version, OS, etc.)

### Suggesting Features
1. Check if feature is already requested
2. Create a new issue with:
   - Clear description of the feature
   - Use case and benefits
   - Possible implementation approach

### Code Contributions

#### Setup Development Environment
```bash
# Fork and clone repository
git clone https://github.com/yourusername/ocms.git
cd ocms

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed

# Create a new branch
git checkout -b feature/your-feature-name
```

#### Coding Standards
- Follow PSR-12 coding standards
- Use Laravel best practices
- Write meaningful commit messages
- Add PHPDoc comments
- Keep functions small and focused
- Use type hints

#### Code Style
```bash
# Format code
./vendor/bin/pint

# Run tests
php artisan test
```

#### Pull Request Process
1. Update documentation if needed
2. Add tests for new features
3. Ensure all tests pass
4. Update CHANGELOG.md
5. Create PR with clear description
6. Link related issues
7. Wait for review

### Commit Message Format
```
type(scope): subject

body

footer
```

**Types:**
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation
- `style`: Code style
- `refactor`: Code refactoring
- `test`: Tests
- `chore`: Maintenance

**Example:**
```
feat(surat-permintaan): add bulk approval feature

- Add checkbox selection
- Add bulk approve action
- Update service layer

Closes #123
```

## 📋 Development Guidelines

### Branch Naming
- `feature/feature-name` - New features
- `bugfix/bug-description` - Bug fixes
- `hotfix/critical-fix` - Critical fixes
- `docs/documentation-update` - Documentation

### Database Changes
- Always create migration files
- Never modify existing migrations
- Add seeders for test data
- Document schema changes

### Testing
- Write unit tests for models
- Write feature tests for controllers
- Test happy path and edge cases
- Aim for >80% code coverage

### Documentation
- Update README for major changes
- Add inline comments for complex logic
- Update API documentation
- Keep CHANGELOG up to date

## 🎯 Priority Areas

We especially welcome contributions in:
- [ ] REST API development
- [ ] Mobile app integration
- [ ] Advanced reporting
- [ ] Performance optimization
- [ ] Automated testing
- [ ] UI/UX improvements
- [ ] Internationalization

## 📝 Code Review Process

1. PR submitted
2. Automated checks (tests, linting)
3. Code review by maintainers
4. Address feedback
5. Approval and merge

## 🏆 Recognition

Contributors will be:
- Listed in CONTRIBUTORS.md
- Mentioned in release notes
- Given credit in documentation

## ❓ Questions?

- Open a discussion in GitHub Discussions
- Join our community chat (if available)
- Email: dev@example.com

## 📜 License

By contributing, you agree that your contributions will be licensed under the same license as the project.

---

**Thank you for contributing to OCMS!** 🎉
