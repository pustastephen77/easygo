import { useState, useEffect, useCallback } from 'react';
import { Flight, Hotel, Destination } from '@/types';
import { apiService } from '@/services/api';

export const useFlights = () => {
  const [flights, setFlights] = useState<Flight[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const fetchFlights = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const data = await apiService.getFlights();
      setFlights(data);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Failed to fetch flights');
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    fetchFlights();
  }, [fetchFlights]);

  return { flights, loading, error, refetch: fetchFlights };
};

export const useHotels = () => {
  const [hotels, setHotels] = useState<Hotel[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const fetchHotels = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const data = await apiService.getHotels();
      setHotels(data);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Failed to fetch hotels');
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    fetchHotels();
  }, [fetchHotels]);

  return { hotels, loading, error, refetch: fetchHotels };
};

export const useDestinations = () => {
  const [destinations, setDestinations] = useState<Destination[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const fetchDestinations = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const data = await apiService.getDestinations();
      setDestinations(data);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Failed to fetch destinations');
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    fetchDestinations();
  }, [fetchDestinations]);

  return { destinations, loading, error, refetch: fetchDestinations };
};

export const useFlightDetail = (id: number) => {
  const [flight, setFlight] = useState<Flight | null>(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    if (!id) return;

    const fetchFlight = async () => {
      setLoading(true);
      setError(null);
      try {
        const data = await apiService.getFlightById(id);
        setFlight(data);
      } catch (err) {
        setError(err instanceof Error ? err.message : 'Failed to fetch flight');
      } finally {
        setLoading(false);
      }
    };

    fetchFlight();
  }, [id]);

  return { flight, loading, error };
};

export const useHotelDetail = (id: number) => {
  const [hotel, setHotel] = useState<Hotel | null>(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    if (!id) return;

    const fetchHotel = async () => {
      setLoading(true);
      setError(null);
      try {
        const data = await apiService.getHotelById(id);
        setHotel(data);
      } catch (err) {
        setError(err instanceof Error ? err.message : 'Failed to fetch hotel');
      } finally {
        setLoading(false);
      }
    };

    fetchHotel();
  }, [id]);

  return { hotel, loading, error };
};
