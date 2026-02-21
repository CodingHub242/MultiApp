import { Routes } from '@angular/router';

export const routes: Routes = [
  {
    path: '',
    redirectTo: 'home',
    pathMatch: 'full',
  },
  {
    path: 'home',
    loadComponent: () => import('./pages/home/home.page').then((m) => m.HomePage),
  },
  {
    path: 'login',
    loadComponent: () => import('./pages/auth/login/login.page').then((m) => m.LoginPage),
  },
  {
    path: 'register',
    loadComponent: () => import('./pages/auth/register/register.page').then((m) => m.RegisterPage),
  },
  {
    path: 'places',
    loadComponent: () => import('./pages/places/places.page').then((m) => m.PlacesPage),
  },
  {
    path: 'places/:id',
    loadComponent: () => import('./pages/places/place-details/place-details.page').then((m) => m.PlaceDetailsPage),
  },
  {
    path: 'companies',
    loadComponent: () => import('./pages/companies/companies.page').then((m) => m.CompaniesPage),
  },
  {
    path: 'companies/:id',
    loadComponent: () => import('./pages/companies/company-details/company-details.page').then((m) => m.CompanyDetailsPage),
  },
  {
    path: 'handymen',
    loadComponent: () => import('./pages/handymen/handymen.page').then((m) => m.HandymenPage),
  },
  {
    path: 'handymen/:id',
    loadComponent: () => import('./pages/handymen/handyman-details/handyman-details.page').then((m) => m.HandymanDetailsPage),
  },
  {
    path: 'handymen/apply',
    loadComponent: () => import('./pages/handymen/apply/apply.page').then((m) => m.ApplyPage),
  },
  {
    path: 'products',
    loadComponent: () => import('./pages/products/products.page').then((m) => m.ProductsPage),
  },
  {
    path: 'products/:id',
    loadComponent: () => import('./pages/products/product-details/product-details.page').then((m) => m.ProductDetailsPage),
  },
  {
    path: 'products/sell',
    loadComponent: () => import('./pages/products/sell/sell.page').then((m) => m.SellPage),
  },
  {
    path: 'events',
    loadComponent: () => import('./pages/events/events.page').then((m) => m.EventsPage),
  },
  {
    path: 'events/:id',
    loadComponent: () => import('./pages/events/event-details/event-details.page').then((m) => m.EventDetailsPage),
  },
  {
    path: 'map',
    loadComponent: () => import('./pages/map/map.page').then((m) => m.MapPage),
  },
  {
    path: 'profile',
    loadComponent: () => import('./pages/profile/profile.page').then((m) => m.ProfilePage),
  },
  {
    path: 'tickets',
    loadComponent: () => import('./pages/profile/tickets/tickets.page').then((m) => m.TicketsPage),
  },
  {
    path: 'orders',
    loadComponent: () => import('./pages/profile/orders/orders.page').then((m) => m.OrdersPage),
  },
  {
    path: 'favorites',
    loadComponent: () => import('./pages/profile/favorites/favorites.page').then((m) => m.FavoritesPage),
  },
];
