# FAC Motorshop

## Overview
FAC Motorshop is a web application designed for motorcycle enthusiasts, providing a platform for users to browse and purchase motorcycle parts and accessories. The application includes user authentication, an admin panel for managing products and orders, and a responsive design for a seamless user experience.

## Project Structure
```
fac-motorshop
├── css
│   └── style.css          # Styles for the website
├── includes
│   ├── db.php             # Database connection management
│   └── auth.php           # User authentication functions
├── admin
│   ├── index.php          # Admin panel entry point
│   └── dashboard.php       # Admin dashboard with site statistics
├── user
│   ├── login.php          # User login form
│   ├── register.php       # User registration form
│   └── profile.php        # User profile management
├── index.php              # Main entry point of the website
├── logout.php             # User logout functionality
└── README.md              # Project documentation
```

## Features
- **User Authentication**: Users can register, log in, and manage their profiles.
- **Admin Panel**: Admins can access a dashboard to manage products and view statistics.
- **Responsive Design**: The application is designed to work on various devices, ensuring a good user experience on both desktop and mobile.

## Setup Instructions
1. Clone the repository to your local machine.
2. Navigate to the project directory.
3. Set up a MySQL database and import the necessary tables.
4. Update the database connection details in `includes/db.php`.
5. Open `index.php` in your web browser to access the application.

## Usage
- Users can register for an account, log in, and browse the shop.
- Admins can log in to the admin panel to manage products and view site statistics.

## Contributing
Contributions are welcome! Please submit a pull request or open an issue for any enhancements or bug fixes.