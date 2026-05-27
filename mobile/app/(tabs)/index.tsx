import React from 'react';
import { View, Text, ScrollView, SafeAreaView, FlatList, TouchableOpacity } from 'react-native';
import { useRouter } from 'expo-router';
import { useFlights, useHotels } from '@/hooks/useData';
import { useCartStore, useAuthStore } from '@/stores';
import { ItemCard, LoadingSpinner, ErrorMessage, styles, COLORS, TYPOGRAPHY } from '@/components/UI';

export default function HomeScreen() {
  const router = useRouter();
  const { flights, loading: flightsLoading } = useFlights();
  const { hotels, loading: hotelsLoading } = useHotels();
  const { user } = useAuthStore();
  const { addItem } = useCartStore();

  const handleFlightPress = (id: number) => {
    router.push(`/flight-detail?id=${id}`);
  };

  const handleHotelPress = (id: number) => {
    router.push(`/hotel-detail?id=${id}`);
  };

  const handleAddFlight = (flight: any) => {
    addItem({
      id: flight.id,
      type: 'flight',
      name: flight.name,
      price: flight.price,
      description: flight.description,
      quantity: 1,
    });
  };

  const handleAddHotel = (hotel: any) => {
    addItem({
      id: hotel.id,
      type: 'hotel',
      name: hotel.name,
      price: hotel.price,
      description: hotel.description,
      quantity: 1,
    });
  };

  if (flightsLoading || hotelsLoading) {
    return <LoadingSpinner />;
  }

  return (
    <SafeAreaView style={styles.safeArea}>
      <ScrollView style={styles.container}>
        <View style={{ paddingVertical: 24 }}>
          <Text style={{ ...TYPOGRAPHY.h1, color: COLORS.text, marginBottom: 8 }}>
            🌍 Explore EasyGo
          </Text>
          <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginBottom: 16 }}>
            {user ? `Welcome, ${user.name}!` : 'Welcome to your travel companion'}
          </Text>

          <View style={styles.section}>
            <View style={{ flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' }}>
              <Text style={styles.sectionTitle}>✈️ Popular Flights</Text>
              <TouchableOpacity onPress={() => router.push('/flights')}>
                <Text style={{ color: COLORS.primary, fontWeight: '600' }}>See all</Text>
              </TouchableOpacity>
            </View>
            {flights.slice(0, 3).map((flight) => (
              <ItemCard
                key={flight.id}
                item={flight}
                onPress={() => handleFlightPress(flight.id)}
                onAddToCart={() => handleAddFlight(flight)}
              />
            ))}
          </View>

          <View style={styles.section}>
            <View style={{ flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' }}>
              <Text style={styles.sectionTitle}>🏨 Featured Hotels</Text>
              <TouchableOpacity onPress={() => router.push('/hotels')}>
                <Text style={{ color: COLORS.primary, fontWeight: '600' }}>See all</Text>
              </TouchableOpacity>
            </View>
            {hotels.slice(0, 3).map((hotel) => (
              <ItemCard
                key={hotel.id}
                item={hotel}
                onPress={() => handleHotelPress(hotel.id)}
                onAddToCart={() => handleAddHotel(hotel)}
              />
            ))}
          </View>
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
