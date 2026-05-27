import React from 'react';
import { View, Text, ScrollView, SafeAreaView, FlatList } from 'react-native';
import { useRouter } from 'expo-router';
import { useFlights } from '@/hooks/useData';
import { useCartStore } from '@/stores';
import { ItemCard, LoadingSpinner, ErrorMessage, styles, COLORS, TYPOGRAPHY } from '@/components/UI';

export default function FlightsScreen() {
  const router = useRouter();
  const { flights, loading, error, refetch } = useFlights();
  const { addItem } = useCartStore();

  if (loading) {
    return <LoadingSpinner />;
  }

  if (error) {
    return <ErrorMessage message={error} onRetry={refetch} />;
  }

  const handleAddToCart = (flight: any) => {
    addItem({
      id: flight.id,
      type: 'flight',
      name: flight.name,
      price: flight.price,
      description: flight.description,
      quantity: 1,
    });
  };

  const handlePress = (id: number) => {
    router.push(`/flight-detail?id=${id}`);
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <View style={{ ...styles.header, paddingHorizontal: 16 }}>
        <Text style={styles.headerTitle}>✈️ Flights</Text>
        <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginTop: 4 }}>
          {flights.length} destinations available
        </Text>
      </View>
      <ScrollView style={styles.container}>
        <View style={{ paddingVertical: 16 }}>
          {flights.map((flight) => (
            <ItemCard
              key={flight.id}
              item={flight}
              onPress={() => handlePress(flight.id)}
              onAddToCart={() => handleAddToCart(flight)}
            />
          ))}
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
