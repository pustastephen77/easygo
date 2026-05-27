export interface Flight {
  id: number;
  name: string;
  price: number;
  description: string;
}

export interface Hotel {
  id: number;
  name: string;
  price: number;
  description: string;
}

export interface Destination {
  id: number;
  name: string;
  price: number;
  description: string;
}

export interface BookingItem {
  id: number;
  booking_id: number;
  item_type: 'flight' | 'hotel' | 'destination';
  item_id: number;
  qty: number;
  price: number;
}

export interface Booking {
  id: number;
  customer_name: string;
  customer_email: string;
  travel_date: string;
  total: number;
  created_at: string;
  items?: BookingItem[];
}

export interface CartItem {
  id: number;
  type: 'flight' | 'hotel' | 'destination';
  name: string;
  price: number;
  quantity: number;
  description: string;
}

export interface User {
  id: number;
  name: string;
  email: string;
  created_at?: string;
}

export interface AuthResponse {
  success: boolean;
  message: string;
  user?: User;
  token?: string;
}

export interface PaymentSession {
  session_id: string;
  client_secret: string;
  amount: number;
  currency: string;
}

export interface SearchFilters {
  destination?: string;
  checkIn?: string;
  checkOut?: string;
  guests?: number;
  priceRange?: {
    min: number;
    max: number;
  };
}
