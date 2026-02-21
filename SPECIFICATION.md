# MULTI App Specification

## Project Overview
**Project Name:** MULTI - Multi-Service Mobile Application
**Type:** Cross-platform Mobile Application (Ionic/Angular + Laravel Backend)
**Core Functionality:** A comprehensive service marketplace combining tourism, construction, handyman services, sales, and event ticketing in one platform.
**Target Users:** Consumers seeking local services, service providers, event-goers, tourists

---

## Technology Stack

### Frontend
- **Framework:** Ionic 8 with Angular 20
- **Language:** TypeScript
- **Maps:** Google Maps API
- **Storage:** Capacitor Storage
- **HTTP:** Angular HttpClient

### Backend
- **Framework:** Laravel 11
- **Database:** MySQL
- **Authentication:** Laravel Sanctum (API Tokens)
- **File Storage:** Laravel Storage

---

## UI/UX Specification

### Color Palette
- **Primary:** brown (Blue)
- **Secondary:** #50C878 (Emerald Green)
- **Accent:** #FF6B6B (Coral Red)
- **Background:** #F8F9FA (Light Gray)
- **Surface:** #FFFFFF (White)
- **Text Primary:** #2D3436
- **Text Secondary:** #636E72
- **Success:** #00B894
- **Warning:** #FDCB6E
- **Error:** #E74C3C

### Typography
- **Font Family:** 'Inter', sans-serif
- **Headings:** 
  - H1: 28px, Bold (700)
  - H2: 24px, Semi-Bold (600)
  - H3: 20px, Semi-Bold (600)
  - H4: 18px, Medium (500)
- **Body:** 16px, Regular (400)
- **Small:** 14px, Regular (400)
- **Caption:** 12px, Regular (400)

### Spacing System
- **xs:** 4px
- **sm:** 8px
- **md:** 16px
- **lg:** 24px
- **xl:** 32px
- **xxl:** 48px

---

## Module Specifications

### 1. Authentication Module
- User Registration (Email, Phone, Password)
- User Login
- Guest Access (Limited features)
- Password Reset
- Profile Management

### 2. Shops & Tourism Module (A)
**Features:**
- Browse tourist places (beaches, parks, museums, landmarks)
- Browse restaurants (with menus, prices)
- Browse shops (jewellery, groceries, clothing, perfumes, fashion, beauty care)
- Price range indicators ($, $$, $$$)
- AI-powered recommendations based on location and preferences
- Location-based search
- Favorite places

**Data Fields:**
- Place name, description, images
- Category (tourist, restaurant, shop)
- Sub-category (jewellery, groceries, etc.)
- Price range (1-5 Cedis, 5-20 Cedis, 20-50 Cedis, 50+ Cedis)
- Location coordinates
- Operating hours
- Contact information
- Ratings

### 3. Google Maps Integration
**Features:**
- Interactive map with custom markers
- Marker animation on selection
- Directions from user location to destination
- Distance calculation
- Reward system tracking (10 Cedis per verified visit)
- Location visit history (securely stored)
- Geofencing for visit verification

**Marker Types:**
- Tourist: Blue pin
- Restaurant: Orange pin
- Shop: Green pin
- Event: Red pin
- Construction: Purple pin
- Handyman: Yellow pin

### 4. Construction & Decoration Module (B)
**Features:**
- Search interior design companies
- Search construction companies
- Company profiles with portfolio
- Services offered
- Contact and booking
- Multi-category support (companies can be in multiple categories)

**Categories:**
- Interior Design
- Construction
- Architecture
- Renovation
- Landscaping

### 5. Handyman Module (C)
**Features:**
- Service provider registration
- Document upload (ID, certifications)
- Admin verification system
- Service categories (carpenter, electrician, plumber, painter, etc.)
- User reviews and ratings
- Booking system

**Handyman Categories:**
- Carpenter
- Electrician
- Plumber
- Painter
- HVAC Technician
- Appliance Repair
- General Maintenance
- Landscaper
- Roofer
- Mason

**Verification Process:**
1. Submit application with documents
2. Admin reviews documents
3. Approval/Rejection with feedback
4. Approved handymen appear in search

### 6. Sales Module (D)
**Features:**
- Product listing for sale
- Image upload
- Category organization
- Price and description
- Seller verification
- Buyer-seller messaging
- Transaction tracking

**Categories:**
- Electronics
- Vehicles
- Furniture
- Clothing
- Jewelry
- Home & Garden
- Sports
- Books
- Other

**Verification Process:**
1. Seller uploads product with images
2. Admin verifies authenticity
3. Approved items appear in marketplace

### 7. Events Module (E)
**Features:**
- Event listing (chalé concerts, events)
- Ticket purchase with discount
- Discount codes for MULTI users
- Event details (date, time, venue, price)
- Ticket quantity selection
- Order history
- QR code tickets

**Discount System:**
- Standard discount: 10% for logged-in users
- Special discount: Up to 50% on selected events
- Promo code integration

---

## Database Schema

### Users Table
- id, name, email, phone, password, role, avatar, is_verified, created_at, updated_at

### Places Table (Tourism/Shops)
- id, name, description, category, sub_category, price_range, latitude, longitude, address, phone, website, opening_hours, images, rating, created_at

### Construction Companies Table
- id, name, description, categories (JSON), services, address, phone, email, website, images, portfolio, rating, is_verified, created_at

### Handymen Table
- id, user_id, category, skills, experience, hourly_rate, location, phone, id_card_path, certification_paths, is_verified, rating, reviews_count, created_at

### Products Table (Sales)
- id, seller_id, name, description, category, price, images, condition, is_verified, created_at

### Events Table
- id, organizer_id, name, description, venue, date, time, ticket_price, discount_price, total_tickets, available_tickets, image, is_featured, created_at

### Tickets Table
- id, event_id, user_id, quantity, total_price, qr_code, status, created_at

### Location History Table
- id, user_id, place_id, visited_at, reward_claimed, created_at

### Orders Table
- id, user_id, product_id, seller_id, status, total_amount, created_at

---

## API Endpoints

### Authentication
- POST /api/auth/register
- POST /api/auth/login
- POST /api/auth/logout
- GET /api/auth/user
- POST /api/auth/password-reset

### Places
- GET /api/places
- GET /api/places/{id}
- GET /api/places/search
- GET /api/places/nearby
- POST /api/places/favorites
- GET /api/places/ai-suggestions

### Companies
- GET /api/companies
- GET /api/companies/{id}
- GET /api/companies/search
- POST /api/companies

### Handymen
- GET /api/handymen
- GET /api/handymen/{id}
- POST /api/handymen/apply
- PUT /api/handymen/{id}/verify
- GET /api/handymen/categories

### Products
- GET /api/products
- GET /api/products/{id}
- POST /api/products
- PUT /api/products/{id}/verify

### Events
- GET /api/events
- GET /api/events/{id}
- POST /api/events
- POST /api/events/{id}/purchase
- GET /api/events/discounts

### Location
- POST /api/location/visit
- GET /api/location/history
- POST /api/location/verify-visit

---

## Security Features
1. **Data Encryption:** All sensitive data encrypted at rest
2. **HTTPS:** TLS/SSL for all API communications
3. **Input Validation:** Server-side validation for all inputs
4. **Rate Limiting:** Prevent API abuse
5. **CSRF Protection:** Laravel CSRF tokens
6. **XSS Prevention:** Output encoding
7. **SQL Injection Prevention:** Parameterized queries
8. **Authentication:** Token-based with expiration
9. **Location History Privacy:** User-controlled visibility

---

## Reward System
- **Trigger:** User visits partner location and makes purchase
- **Reward:** 10 Cedis credit
- **Limit:** 3 locations per day (3x daily)
- **Verification:** GPS coordinates + timestamp
- **Payout:** App wallet balance

---

## Pages Structure

### Frontend Pages
1. **Splash Screen** - App branding
2. **Login/Register** - Authentication
3. **Home** - Dashboard with category tiles
4. **Explore** - Search and browse places
5. **Map View** - Google Maps integration
6. **Handymen** - Service provider listings
7. **Marketplace** - Sales products
8. **Events** - Event listings and tickets
9. **Profile** - User dashboard and settings
10. **Place Details** - Individual place information
11. **Company Details** - Construction company info
12. **Handyman Details** - Service provider profile
13. **Product Details** - Item for sale
14. **Event Details** - Event information
15. **Checkout** - Payment and purchase
16. **My Orders** - Purchase history
17. **My Tickets** - Event tickets
18. **Apply as Handyman** - Registration form
19. **Sell Product** - Product listing form

---

## Implementation Phases

### Phase 1: Backend Setup
- Laravel project initialization
- Database configuration
- Authentication system
- Basic API structure

### Phase 2: Core Features
- Places/Tourism API
- Companies API
- Handymen API
- Products API
- Events API
- Location tracking API

### Phase 3: Frontend Setup
- Ionic project structure
- Navigation and routing
- Theme and styling
- Authentication pages

### Phase 4: Feature Implementation
- All module pages
- Google Maps integration
- Forms and submissions
- User dashboard

### Phase 5: Testing & Polish
- Bug fixes
- Performance optimization
- UI/UX refinements
- Security audit
