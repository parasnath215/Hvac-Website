# Project Details & Architecture Guide

This document explains the underlying architecture, the technologies used, and the full application flow of the Unitech Aircon HVAC website.

---

## 1. Technologies & Languages Used

| Technology / Tool | Language | Where It Is Used | Purpose |
| :--- | :--- | :--- | :--- |
| **Laravel 11** | PHP | Backend (`app/`, `routes/`, `database/`) | Handles routing, business logic, form validation, and database interactions securely on the server. |
| **React 18** | JavaScript / JSX | Frontend (`resources/js/`) | Builds the interactive User Interface, pages, and reusable UI components. |
| **Inertia.js** | JS / PHP | Bridge (Controllers & React) | Connects the Laravel backend to the React frontend. It allows React to be used as a view layer without needing a complex REST API setup. |
| **Tailwind CSS** | CSS / Utility Classes | Frontend (inside JSX) | Provides rapid styling directly inside the React components, ensuring the app is fully responsive and modern. |
| **SQLite** (Default) | SQL | Database (`database/`) | Stores all persistent data like the Product catalog and submitted Enquiries. (Can easily be swapped to MySQL or PostgreSQL for production). |
| **Vite** | JavaScript | Build Tool (`vite.config.js`) | Compiles the React JSX and Tailwind CSS into vanilla assets that the browser can read. Provides Hot Module Replacement (HMR) for fast local development. |

---

## 2. Architecture Overview

This project uses a **Monolithic Architecture with Inertia.js**.

Traditional Single Page Applications (SPAs) require you to build a standalone frontend app (e.g., Next.js or React) and a separate backend API (e.g., Express or Laravel API), which communicate via JSON APIs (`fetch` or `axios`).

**Inertia.js changes this paradigm.** It allows us to build single-page React apps using classic server-side routing and controllers. 

### How Inertia.js Works:
1. The user clicks a link (using Inertia's `<Link>` component).
2. Inertia intercepts the click and makes an XHR (Ajax) request to the Laravel backend.
3. The Laravel routing (`routes/web.php`) points to a Controller.
4. The Controller fetches data from the database using Eloquent Models.
5. The Controller returns a response: `Inertia::render('PageName', ['data' => $data])`.
6. Inertia receives the JSON response and automatically swaps out the React component with the new data, creating a seamless, no-reload experience.

---

## 3. Directory Structure & Flow

Here is where the core functionality resides in your project:

### Backend (Laravel / PHP)
- `routes/web.php`: The central nervous system. Defines all the URLs of the application (e.g., `/products`, `/contact`).
- `app/Http/Controllers/`: Contains the logic for what happens when a URL is visited.
  - `ProductController.php`: Handles fetching products from the database and passing them to the React frontend.
  - `EnquiryController.php`: Handles saving new contact requests to the database.
- `app/Models/`: Defines the structure of the database tables.
  - `Product.php`: The product model.
  - `Enquiry.php`: The enquiry model.
- `database/migrations/`: Contains the schema scripts that create the actual tables in the database.

### Frontend (React / JavaScript)
- `resources/js/main.jsx`: The entry point that boots up React and Inertia.
- `resources/js/pages/`: Contains the top-level React components that act as pages (e.g., `ProductsPage.jsx`, `ContactPage.jsx`, `AdminProducts.jsx`).
- `resources/js/components/`: Reusable UI pieces like `Header.jsx`, `Footer.jsx`, `Button.jsx`, etc.
- `resources/views/app.blade.php`: The base HTML file where Laravel injects the React application.

---

## 4. Full Application Flow Examples

### Scenario A: Viewing the Products Page
1. **User Request**: The user navigates to `http://yoursite.com/products`.
2. **Routing**: Laravel's `routes/web.php` receives the request and directs it to the `ProductController`.
3. **Database Fetch**: The Controller uses the `Product` model to query all active products from the SQLite database.
4. **Render Command**: The Controller executes `return Inertia::render('ProductsPage', ['initialProducts' => $products]);`
5. **Frontend Display**: Inertia takes the `$products` array, passes it into `resources/js/pages/ProductsPage.jsx` as a prop, and React renders the beautiful UI on the user's screen.

### Scenario B: Submitting a Contact Enquiry
1. **User Action**: The user fills out the form on the `/contact` page and clicks "Send".
2. **Frontend Submission**: The React component uses Inertia's `useForm` hook to trigger `post('/contact')`.
3. **Backend Processing**: Laravel's `web.php` routes the POST request to `EnquiryController@store`.
4. **Database Save**: The Controller validates the input (checking for required fields) and saves the new row to the `enquiries` table using the `Enquiry` model.
5. **Response**: The Controller redirects the user back to the contact page with a success signal.
6. **Frontend Update**: Inertia catches the redirect and updates the React state to show the "Success" message without refreshing the browser page.
