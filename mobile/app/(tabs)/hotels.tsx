import React from 'react';
import { View, Text, ScrollView, SafeAreaView } from 'react-native';
import { useRouter } from 'expo-router';
import { useHotels } from '@/hooks/useData';
import { useCartStore } from '@/stores';
import { ItemCard, LoadingSpinner, ErrorMessage, styles, COLORS, TYPOGRAPHY } from '@/components/UI';

export default function HotelsScreen() {
  const router = useRouter();
  const { hotels, loading, error, refetch } = useHotels();
  const { addItem } = useCartStore();

  if (loading) {
    return <LoadingSpinner />;
  }

  if (error) {
    return <ErrorMessage message={error} onRetry={refetch} />;
  }

  const handleAddToCart = (hotel: any) => {
    addItem({
      id: hotel.id,
      type: 'hotel',
      name: hotel.name,
      price: hotel.price,
      description: hotel.description,
      quantity: 1,
    });
  };

  const handlePress = (id: number) => {
    router.push(`/hotel-detail?id=${id}`);
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <View style={{ ...styles.header, paddingHorizontal: 16 }}>
        <Text style={styles.headerTitle}>🏨 Hotels</Text>
        <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginTop: 4 }}>
          {hotels.length} accommodations available
        </Text>
      </View>
      <ScrollView style={styles.container}>
        <View style={{ paddingVertical: 16 }}>
          {hotels.map((hotel) => (
            <ItemCard
              key={hotel.id}
              item={hotel}
              onPress={() => handlePress(hotel.id)}
              onAddToCart={() => handleAddToCart(hotel)}
            />
          ))}
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
