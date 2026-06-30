# Vue 3 Frontend Folder Structure

## Root Level Files

- **package.json** - Project dependencies and scripts configuration
- **package-lock.json** - Lock file for exact dependency versions
- **vite.config.js** - Vite build tool configuration
- **tailwind.config.js** - Tailwind CSS configuration
- **postcss.config.js** - PostCSS configuration for Tailwind
- **index.html** - Entry HTML file for the Vue application
- **.env** - Environment variables for the application
- **.gitignore** - Git ignore rules
- **README.md** - Project documentation

## Root Level Directories

### **public/**
- **Purpose**: Static assets that are served directly without processing
- **Contents**: Images, favicons, and files that need to be accessible at the root URL

### **node_modules/**
- **Purpose**: Installed npm packages and dependencies
- **Note**: Auto-generated, not committed to version control

### **src/**
- **Purpose**: Main application source code
- **All development work happens in this directory**

## src/ Directory Structure

### **App.vue**
- **Purpose**: Root Vue component that mounts the application
- **Contains**: Router-view for rendering different pages

### **main.js**
- **Purpose**: Application entry point
- **Contains**: Vue app initialization, Pinia setup, router registration

### **style.css**
- **Purpose**: Global styles and CSS variables
- **Contains**: Luxury theme variables, animations, utility classes

### **api/**
- **Purpose**: API service layer for backend communication
- **Contents**: 
  - `api.js` - Main axios instance configuration
  - `axios.js` - Axios base configuration
  - `auth.js` - Authentication API calls
  - `cart.js` - Cart API calls
  - `category.js` - Category API calls
  - `checkout.js` - Checkout API calls
  - `Home.js` - Home page data API calls
  - `order.js` - Order API calls
  - `payment.js` - Payment API calls
  - `ProductDetail.js` - Product detail API calls
  - `product.js` - Product API calls
  - `profile.js` - User profile API calls
  - `register.js` - Registration API calls
  - `review.js` - Review API calls
  - `shop.js` - Shop API calls
  - `userFeature.js` - User feature API calls
  - `wishlist.js` - Wishlist API calls
  - `admin.js` - Admin dashboard API calls

### **assets/**
- **Purpose**: Static assets imported into components
- **Contents**: 
  - `hero.png` - Hero section image
  - `vite.svg` - Vite logo
  - `vue.svg` - Vue logo
  - `images/` - Additional images directory
  - `styles/` - Additional styles directory

### **components/**
- **Purpose**: Reusable Vue components
- **Contents**:
  - `Navbar.vue` - Navigation header with cart/wishlist counts
  - `Footer.vue` - Footer with links and social media
  - `ProductCard.vue` - Product display card component
  - `Loading.vue` - Loading spinner component
  - `SearchBar.vue` - Search input component
  - `CategoryFilter.vue` - Category filter sidebar component
  - `HelloWorld.vue` - Example component (can be removed)

### **layouts/**
- **Purpose**: Page layout wrappers
- **Contents**:
  - `Mainlayout.vue` - Customer layout with Navbar and Footer
  - `Authlayout.vue` - Authentication page layout (centered)

### **router/**
- **Purpose**: Vue Router configuration
- **Contents**:
  - `index.js` - Route definitions and navigation guards

### **routes/**
- **Purpose**: Route definitions (alternative structure)
- **Contents**:
  - `index.js` - Route configurations

### **stores/**
- **Purpose**: Pinia state management stores
- **Contents**:
  - `auth.js` - Authentication state (user, token, login/logout)
  - `cart.js` - Shopping cart state (items, total, CRUD operations)
  - `wishlist.js` - Wishlist state (items, add/remove operations)

### **views/**
- **Purpose**: Page-level components
- **Contents**:
  - `Home.vue` - Homepage with hero and featured products
  - `Products.vue` - Products listing with filters
  - `ProductDetail.vue` - Individual product details
  - `Cart.vue` - Shopping cart page
  - `Checkout.vue` - Checkout process
  - `Wishlist.vue` - User wishlist
  - `Login.vue` - Login page
  - `Register.vue` - Registration page
  - `Profile.vue` - User profile page
  - `Order.vue` - Order history/details
  - `Payment.vue` - Payment processing
  - `Review.vue` - Product reviews
  - `Search.vue` - Search results page
  - `Shop.vue` - Shop page
  - `FragranceLibrary.vue` - Fragrance library page
  - `Heritage.vue` - Brand heritage page
  - `Gifting.vue` - Gifting services page
  - `Caregory.vue` - Category page (typo, should be Category.vue)
  - `UserFeature.vue` - User features page
  - `Admin.vue` - Admin dashboard

## Architecture Principles

### **Separation of Concerns**
- **API Layer**: All backend communication centralized in `api/`
- **State Management**: Global state in `stores/` using Pinia
- **UI Components**: Reusable components in `components/`
- **Page Components**: Full-page views in `views/`
- **Layouts**: Page structure wrappers in `layouts/`

### **Scalability**
- Modular structure allows easy addition of new features
- API services can be extended without touching components
- State management is centralized and predictable
- Components are reusable across the application

### **Maintainability**
- Clear folder structure makes navigation intuitive
- Related files are grouped together
- Naming conventions follow Vue.js best practices
- Configuration files are at the root for easy access
