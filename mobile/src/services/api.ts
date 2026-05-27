import axios, { AxiosInstance } from 'axios';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { Flight, Hotel, Destination, Booking, AuthResponse, PaymentSession, CartItem } from '@/types';

const API_URL = process.env.EXPO_PUBLIC_API_URL || 'http://localhost:8000';

class ApiService {
  private api: AxiosInstance;
  private token: string | null = null;

  constructor() {
    this.api = axios.create({
      baseURL: API_URL,
      timeout: 10000,
      headers: {
        'Content-Type': 'application/json',
      },
    });

    // Add request interceptor for authentication
    this.api.interceptors.request.use(async (config) => {
      const token = await this.getToken();
      if (token) {
        config.headers.Authorization = `Bearer ${token}`;
      }
      return config;
    });

    // Add response interceptor for error handling
    this.api.interceptors.response.use(
      (response) => response,
      (error) => {
        if (error.response?.status === 401) {
          this.clearToken();
        }
        return Promise.reject(error);
      }
    );

    this.initialize();
  }

  private async initialize() {
    this.token = await this.getToken();
  }

  private async getToken(): Promise<string | null> {
    try {
      return await AsyncStorage.getItem('authToken');
    } catch (error) {
      console.error('Error retrieving token:', error);
      return null;
    }
  }

  private async setToken(token: string): Promise<void> {
    try {
      await AsyncStorage.setItem('authToken', token);
      this.token = token;
    } catch (error) {
      console.error('Error storing token:', error);
    }
  }

  private async clearToken(): Promise<void> {
    try {
      await AsyncStorage.removeItem('authToken');
      this.token = null;
    } catch (error) {
      console.error('Error clearing token:', error);
    }
  }

  // Authentication endpoints
  async login(email: string, password: string): Promise<AuthResponse> {
    try {
      const response = await this.api.post('/api/auth/login', { email, password });
      if (response.data.token) {
        await this.setToken(response.data.token);
      }
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async signup(name: string, email: string, password: string): Promise<AuthResponse> {
    try {
      const response = await this.api.post('/api/auth/signup', { name, email, password });
      if (response.data.token) {
        await this.setToken(response.data.token);
      }
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async logout(): Promise<void> {
    try {
      await this.api.post('/api/auth/logout');
      await this.clearToken();
    } catch (error) {
      await this.clearToken();
      throw this.handleError(error);
    }
  }

  async getCurrentUser(): Promise<any> {
    try {
      const response = await this.api.get('/api/auth/me');
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  // Flights endpoints
  async getFlights(): Promise<Flight[]> {
    try {
      const response = await this.api.get('/api/flights');
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async getFlightById(id: number): Promise<Flight> {
    try {
      const response = await this.api.get(`/api/flights/${id}`);
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async searchFlights(params: any): Promise<Flight[]> {
    try {
      const response = await this.api.get('/api/flights/search', { params });
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  // Hotels endpoints
  async getHotels(): Promise<Hotel[]> {
    try {
      const response = await this.api.get('/api/hotels');
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async getHotelById(id: number): Promise<Hotel> {
    try {
      const response = await this.api.get(`/api/hotels/${id}`);
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async searchHotels(params: any): Promise<Hotel[]> {
    try {
      const response = await this.api.get('/api/hotels/search', { params });
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  // Destinations endpoints
  async getDestinations(): Promise<Destination[]> {
    try {
      const response = await this.api.get('/api/destinations');
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async getDestinationById(id: number): Promise<Destination> {
    try {
      const response = await this.api.get(`/api/destinations/${id}`);
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  // Bookings endpoints
  async createBooking(customerName: string, customerEmail: string, items: CartItem[], travelDate: string): Promise<Booking> {
    try {
      const response = await this.api.post('/api/bookings', {
        customer_name: customerName,
        customer_email: customerEmail,
        travel_date: travelDate,
        items: items.map(item => ({
          item_type: item.type,
          item_id: item.id,
          qty: item.quantity,
          price: item.price,
        })),
      });
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async getBookings(): Promise<Booking[]> {
    try {
      const response = await this.api.get('/api/bookings');
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async getBookingById(id: number): Promise<Booking> {
    try {
      const response = await this.api.get(`/api/bookings/${id}`);
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  // Payment endpoints
  async createPaymentSession(bookingId: number, amount: number): Promise<PaymentSession> {
    try {
      const response = await this.api.post('/api/payments/create-session', {
        booking_id: bookingId,
        amount: amount,
      });
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async confirmPayment(paymentId: string, bookingId: number): Promise<any> {
    try {
      const response = await this.api.post('/api/payments/confirm', {
        payment_id: paymentId,
        booking_id: bookingId,
      });
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  async getPaymentMethods(): Promise<any[]> {
    try {
      const response = await this.api.get('/api/payments/methods');
      return response.data;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  // Cart endpoints
  async getCartCount(): Promise<number> {
    try {
      const response = await this.api.get('/api/cart/count');
      return response.data.count || 0;
    } catch (error) {
      throw this.handleError(error);
    }
  }

  private handleError(error: any): Error {
    if (axios.isAxiosError(error)) {
      const message = error.response?.data?.message || error.message || 'An error occurred';
      return new Error(message);
    }
    return error instanceof Error ? error : new Error('Unknown error occurred');
  }

  isAuthenticated(): boolean {
    return !!this.token;
  }

  async isTokenValid(): Promise<boolean> {
    try {
      await this.getCurrentUser();
      return true;
    } catch {
      return false;
    }
  }
}

export const apiService = new ApiService();
