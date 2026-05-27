import React from 'react';
import { View, Text, ScrollView, SafeAreaView } from 'react-native';
import { useLocalSearchParams, useRouter } from 'expo-router';
import { useFlightDetail } from '@/hooks/useData';
import { useCartStore } from '@/stores';
import { Button, LoadingSpinner, ErrorMessage, styles, COLORS, TYPOGRAPHY } from '@/components/UI';

export default function FlightDetailScreen() {
  const router = useRouter();
  const { id } = useLocalSearchParams();
  const flightId = typeof id === 'string' ? parseInt(id) : 0;
  const { flight, loading, error } = useFlightDetail(flightId);
  const { addItem } = useCartStore();

  if (loading) {
    return <LoadingSpinner />;
  }

  if (error || !flight) {
    return <ErrorMessage message={error || 'Flight not found'} onRetry={() => router.back()} />;
  }

  const handleAddToCart = () => {
    addItem({
      id: flight.id,
      type: 'flight',
      name: flight.name,
      price: flight.price,
      description: flight.description,
      quantity: 1,
    });
    router.push('/(tabs)/cart');
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <ScrollView style={styles.container}>
        <View style={{ paddingVertical: 16 }}>
          <View
            style={{
              backgroundColor: COLORS.background,
              borderRadius: 12,
              height: 250,
              marginBottom: 24,
            }}
          />

          <Text style={{ ...TYPOGRAPHY.h1, color: COLORS.text, marginBottom: 12 }}>
            ✈️ {flight.name}
          </Text>

          <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginBottom: 24 }}>
            {flight.description}
          </Text>

          <View style={styles.card}>
            <Text style={{ ...TYPOGRAPHY.caption, color: COLORS.textSecondary, marginBottom: 8 }}>
              PRICE
            </Text>
            <Text style={{ ...TYPOGRAPHY.h1, color: COLORS.primary }}>
              ${flight.price.toFixed(2)}
            </Text>
          </View>

          <View style={styles.card}>
            <Text style={{ ...TYPOGRAPHY.caption, color: COLORS.textSecondary, marginBottom: 12 }}>
              INCLUDES
            </Text>
            <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text, marginBottom: 8 }}>
              ✓ Round-trip flight
            </Text>
            <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text, marginBottom: 8 }}>
              ✓ Airport transfers
            </Text>
            <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text, marginBottom: 8 }}>
              ✓ Flight insurance
            </Text>
            <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text }}>
              ✓ 24/7 support
            </Text>
          </View>

          <Button
            label="Add to Cart"
            onPress={handleAddToCart}
          />

          <Button
            label="Go Back"
            onPress={() => router.back()}
            variant="secondary"
          />
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
