import { create } from 'zustand';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { User, CartItem, Booking } from '@/types';
import { apiService } from '@/services/api';

interface AuthStore {
  user: User | null;
  loading: boolean;
  error: string | null;
  isAuthenticated: boolean;
  login: (email: string, password: string) => Promise<void>;
  signup: (name: string, email: string, password: string) => Promise<void>;
  logout: () => Promise<void>;
  checkAuthStatus: () => Promise<void>;
  clearError: () => void;
}

export const useAuthStore = create<AuthStore>((set) => ({
  user: null,
  loading: false,
  error: null,
  isAuthenticated: false,

  login: async (email, password) => {
    set({ loading: true, error: null });
    try {
      const response = await apiService.login(email, password);
      if (response.user) {
        set({ user: response.user, isAuthenticated: true });
        await AsyncStorage.setItem('user', JSON.stringify(response.user));
      }
    } catch (error) {
      const message = error instanceof Error ? error.message : 'Login failed';
      set({ error: message });
      throw error;
    } finally {
      set({ loading: false });
    }
  },

  signup: async (name, email, password) => {
    set({ loading: true, error: null });
    try {
      const response = await apiService.signup(name, email, password);
      if (response.user) {
        set({ user: response.user, isAuthenticated: true });
        await AsyncStorage.setItem('user', JSON.stringify(response.user));
      }
    } catch (error) {
      const message = error instanceof Error ? error.message : 'Signup failed';
      set({ error: message });
      throw error;
    } finally {
      set({ loading: false });
    }
  },

  logout: async () => {
    set({ loading: true });
    try {
      await apiService.logout();
      set({ user: null, isAuthenticated: false, error: null });
      await AsyncStorage.removeItem('user');
    } catch (error) {
      console.error('Logout error:', error);
    } finally {
      set({ loading: false });
    }
  },

  checkAuthStatus: async () => {
    set({ loading: true });
    try {
      const isValid = await apiService.isTokenValid();
      if (isValid) {
        const user = await apiService.getCurrentUser();
        set({ user, isAuthenticated: true });
        await AsyncStorage.setItem('user', JSON.stringify(user));
      } else {
        set({ isAuthenticated: false });
      }
    } catch (error) {
      set({ isAuthenticated: false });
    } finally {
      set({ loading: false });
    }
  },

  clearError: () => set({ error: null }),
}));

interface CartStore {
  items: CartItem[];
  total: number;
  addItem: (item: CartItem) => void;
  removeItem: (id: number, type: string) => void;
  updateQuantity: (id: number, type: string, quantity: number) => void;
  clearCart: () => void;
  loadCart: () => Promise<void>;
  saveCart: () => Promise<void>;
}

export const useCartStore = create<CartStore>((set, get) => ({
  items: [],
  total: 0,

  addItem: (item: CartItem) => {
    set((state) => {
      const existing = state.items.find(
        (i) => i.id === item.id && i.type === item.type
      );
      let newItems;
      if (existing) {
        newItems = state.items.map((i) =>
          i.id === item.id && i.type === item.type
            ? { ...i, quantity: i.quantity + (item.quantity || 1) }
            : i
        );
      } else {
        newItems = [...state.items, { ...item, quantity: item.quantity || 1 }];
      }
      const total = newItems.reduce((sum, i) => sum + i.price * i.quantity, 0);
      return { items: newItems, total };
    });
    get().saveCart();
  },

  removeItem: (id: number, type: string) => {
    set((state) => {
      const newItems = state.items.filter((i) => !(i.id === id && i.type === type));
      const total = newItems.reduce((sum, i) => sum + i.price * i.quantity, 0);
      return { items: newItems, total };
    });
    get().saveCart();
  },

  updateQuantity: (id: number, type: string, quantity: number) => {
    if (quantity <= 0) {
      get().removeItem(id, type);
      return;
    }
    set((state) => {
      const newItems = state.items.map((i) =>
        i.id === id && i.type === type ? { ...i, quantity } : i
      );
      const total = newItems.reduce((sum, i) => sum + i.price * i.quantity, 0);
      return { items: newItems, total };
    });
    get().saveCart();
  },

  clearCart: () => {
    set({ items: [], total: 0 });
    get().saveCart();
  },

  loadCart: async () => {
    try {
      const saved = await AsyncStorage.getItem('cart');
      if (saved) {
        const parsed = JSON.parse(saved);
        const total = parsed.reduce((sum: number, i: CartItem) => sum + i.price * i.quantity, 0);
        set({ items: parsed, total });
      }
    } catch (error) {
      console.error('Error loading cart:', error);
    }
  },

  saveCart: async () => {
    try {
      const items = get().items;
      await AsyncStorage.setItem('cart', JSON.stringify(items));
    } catch (error) {
      console.error('Error saving cart:', error);
    }
  },
}));

interface BookingStore {
  bookings: Booking[];
  loading: boolean;
  error: string | null;
  fetchBookings: () => Promise<void>;
  getBooking: (id: number) => Promise<Booking>;
  clearError: () => void;
}

export const useBookingStore = create<BookingStore>((set) => ({
  bookings: [],
  loading: false,
  error: null,

  fetchBookings: async () => {
    set({ loading: true, error: null });
    try {
      const bookings = await apiService.getBookings();
      set({ bookings });
    } catch (error) {
      const message = error instanceof Error ? error.message : 'Failed to fetch bookings';
      set({ error: message });
    } finally {
      set({ loading: false });
    }
  },

  getBooking: async (id: number) => {
    try {
      return await apiService.getBookingById(id);
    } catch (error) {
      const message = error instanceof Error ? error.message : 'Failed to fetch booking';
      set({ error: message });
      throw error;
    }
  },

  clearError: () => set({ error: null }),
}));
