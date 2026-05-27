import React from 'react';
import { View, Text, ScrollView, SafeAreaView } from 'react-native';
import { useLocalSearchParams, useRouter } from 'expo-router';
import { useHotelDetail } from '@/hooks/useData';
import { useCartStore } from '@/stores';
import { Button, LoadingSpinner, ErrorMessage, styles, COLORS, TYPOGRAPHY } from '@/components/UI';

export default function HotelDetailScreen() {
  const router = useRouter();
  const { id } = useLocalSearchParams();
  const hotelId = typeof id === 'string' ? parseInt(id) : 0;
  const { hotel, loading, error } = useHotelDetail(hotelId);
  const { addItem } = useCartStore();

  if (loading) {
    return <LoadingSpinner />;
  }

  if (error || !hotel) {
    return <ErrorMessage message={error || 'Hotel not found'} onRetry={() => router.back()} />;
  }

  const handleAddToCart = () => {
    addItem({
      id: hotel.id,
      type: 'hotel',
      name: hotel.name,
      price: hotel.price,
      description: hotel.description,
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
            🏨 {hotel.name}
          </Text>

          <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginBottom: 24 }}>
            {hotel.description}
          </Text>

          <View style={styles.card}>
            <Text style={{ ...TYPOGRAPHY.caption, color: COLORS.textSecondary, marginBottom: 8 }}>
              PRICE PER NIGHT
            </Text>
            <Text style={{ ...TYPOGRAPHY.h1, color: COLORS.primary }}>
              ${hotel.price.toFixed(2)}
            </Text>
          </View>

          <View style={styles.card}>
            <Text style={{ ...TYPOGRAPHY.caption, color: COLORS.textSecondary, marginBottom: 12 }}>
              AMENITIES
            </Text>
            <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text, marginBottom: 8 }}>
              ✓ Free WiFi
            </Text>
            <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text, marginBottom: 8 }}>
              ✓ Swimming pool
            </Text>
            <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text, marginBottom: 8 }}>
              ✓ Restaurant & bar
            </Text>
            <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text }}>
              ✓ 24-hour reception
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
