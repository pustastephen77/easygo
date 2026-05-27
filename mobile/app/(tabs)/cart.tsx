import React, { useState } from 'react';
import { View, Text, ScrollView, SafeAreaView, TextInput } from 'react-native';
import { useRouter } from 'expo-router';
import { useCartStore, useAuthStore } from '@/stores';
import { apiService } from '@/services/api';
import { Button, CartItemCard, styles, COLORS, TYPOGRAPHY } from '@/components/UI';

export default function CartScreen() {
  const router = useRouter();
  const { items, total, removeItem, updateQuantity, clearCart } = useCartStore();
  const { user } = useAuthStore();
  const [travelDate, setTravelDate] = useState('');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  const handleCheckout = async () => {
    if (!user) {
      router.push('/(auth)/login');
      return;
    }

    if (!travelDate) {
      setError('Please select a travel date');
      return;
    }

    setLoading(true);
    setError('');

    try {
      const booking = await apiService.createBooking(
        user.name,
        user.email,
        items,
        travelDate
      );

      // Clear cart after successful booking
      clearCart();

      // Proceed to payment
      router.push({
        pathname: '/checkout',
        params: { bookingId: booking.id, amount: total },
      });
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Checkout failed');
    } finally {
      setLoading(false);
    }
  };

  if (items.length === 0) {
    return (
      <SafeAreaView style={styles.safeArea}>
        <View style={{ ...styles.header, paddingHorizontal: 16 }}>
          <Text style={styles.headerTitle}>🛒 Cart</Text>
        </View>
        <View style={{ flex: 1, justifyContent: 'center', alignItems: 'center', padding: 16 }}>
          <Text style={{ ...TYPOGRAPHY.h2, color: COLORS.textSecondary, marginBottom: 16 }}>
            Your cart is empty
          </Text>
          <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginBottom: 24, textAlign: 'center' }}>
            Start adding flights and hotels to begin your adventure!
          </Text>
          <Button
            label="Browse Flights"
            onPress={() => router.push('/(tabs)/flights')}
          />
        </View>
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView style={styles.safeArea}>
      <View style={{ ...styles.header, paddingHorizontal: 16 }}>
        <Text style={styles.headerTitle}>🛒 Cart</Text>
        <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginTop: 4 }}>
          {items.length} item{items.length !== 1 ? 's' : ''}
        </Text>
      </View>
      <ScrollView style={styles.container}>
        <View style={{ paddingVertical: 16 }}>
          {items.map((item) => (
            <CartItemCard
              key={`${item.type}-${item.id}`}
              id={item.id}
              name={item.name}
              price={item.price}
              quantity={item.quantity}
              onRemove={() => removeItem(item.id, item.type)}
              onQuantityChange={(qty) => updateQuantity(item.id, item.type, qty)}
            />
          ))}

          <View style={styles.card}>
            <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text, marginBottom: 12 }}>
              Travel Date
            </Text>
            <TextInput
              style={styles.input}
              placeholder="YYYY-MM-DD"
              value={travelDate}
              onChangeText={setTravelDate}
              editable={!loading}
            />
          </View>

          {error && (
            <View
              style={{
                backgroundColor: COLORS.danger + '20',
                borderRadius: 8,
                padding: 12,
                marginBottom: 16,
              }}
            >
              <Text style={{ color: COLORS.danger }}>{error}</Text>
            </View>
          )}

          <View style={styles.card}>
            <View style={{ flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginBottom: 16 }}>
              <Text style={{ ...TYPOGRAPHY.h3, color: COLORS.text }}>Total</Text>
              <Text style={{ ...TYPOGRAPHY.h2, color: COLORS.primary }}>
                ${total.toFixed(2)}
              </Text>
            </View>
            <Button
              label="Proceed to Checkout"
              onPress={handleCheckout}
              loading={loading}
              disabled={loading || !travelDate}
            />
          </View>
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
