# Changelog

All notable changes to SMF2Donations will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-01-XX

### Added
- Initial release of SMF2Donations
- PayPal payment integration for secure donation processing
- Multi-currency support (USD, EUR, GBP, CAD, AUD, and more)
- Flexible donation amounts (preset values and custom amounts)
- Recurring monthly donation subscriptions via PayPal
- Anonymous donation option for privacy-conscious donors
- Comprehensive admin dashboard with donation statistics
- Monthly goal setting and progress tracking with visual progress bars
- Complete donation history and transaction logging
- Admin settings panel for easy configuration
- Automatic donor member group assignment
- Thank you private message system for donors
- Mobile-responsive donation forms and displays
- Real-time donation ticker for recent activity
- Legacy data import system for existing `treas_donations` tables
- Admin import interface with preview and confirmation
- Duplicate prevention during data import
- Automatic monthly goal updates from imported data
- Member matching by user ID and email during import
- Comprehensive error handling and validation
- Session security and permission-based access control
- SQL injection and XSS protection
- CSRF token validation on all forms
- SMF theme integration with professional styling
- Animated progress bars with shimmer effects
- Print-friendly CSS for donation reports
- JavaScript form validation and user experience enhancements
- Complete language support system (English included)
- BSD 3-Clause license for maximum compatibility
- Comprehensive documentation and README
- SMF Package Manager compatible installation
- Clean uninstall process (preserves donation data by default)

### Security
- Input validation and sanitization on all user inputs
- Parameterized database queries to prevent SQL injection
- CSRF protection on all administrative forms
- Permission checks on all sensitive operations
- Secure PayPal integration using official APIs

### Technical
- Compatible with SMF 2.1.6 and higher
- Uses SMF's built-in database abstraction layer
- Follows SMF coding standards and conventions
- Modular architecture with separate admin and user interfaces
- Responsive CSS grid layout for modern browsers
- Progressive enhancement JavaScript with fallbacks

### Known Issues
- None currently identified

---

## Version History

- **1.0.0** - Initial release with full feature set

## Support

For bug reports, feature requests, and support:
- Visit our support forum
- Check the GitHub repository
- Review the README.md for documentation

## License

SMF2Donations is released under the BSD 3-Clause License, ensuring compatibility with SMF and allowing for community modifications and enhancements.