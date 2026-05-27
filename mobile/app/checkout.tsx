import React, { useState } from 'react';
import { View, Text, ScrollView, SafeAreaView, Switch } from 'react-native';
import { useLocalSearchParams, useRouter } from 'expo-router';
import { Button, LoadingSpinner, styles, COLORS, TYPOGRAPHY } from '@/components/UI';
import { apiService } from '@/services/api';

export default function CheckoutScreen() {
  const router = useRouter();
  const { bookingId, amount } = useLocalSearchParams();
  const [paymentMethod, setPaymentMethod] = useState<'stripe' | 'paypal'>('stripe');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  const bookingIdNum = typeof bookingId === 'string' ? parseInt(bookingId) : 0;
  const totalAmount = typeof amount === 'string' ? parseFloat(amount) : 0;

  const handlePayment = async () => {
    setLoading(true);
    setError('');

    try {
      // Create payment session
      const session = await apiService.createPaymentSession(bookingIdNum, totalAmount);

      if (paymentMethod === 'stripe') {
        // Redirect to Stripe checkout
        // In a real app, you'd use @stripe/stripe-react-native
        console.log('Stripe session:', session);
      } else {
        // Redirect to PayPal
        console.log('PayPal session:', session);
      }

      // For demo, confirm payment immediately
      await apiService.confirmPayment(session.session_id, bookingIdNum);

      // Show success
      router.replace({
        pathname: '/payment-success',
        params: { bookingId: bookingIdNum },
      });
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Payment failed');
    } finally {
      setLoading(false);
    }
  };

  if (!bookingIdNum) {
    return (
      <SafeAreaView style={styles.safeArea}>
        <View style={{ flex: 1, justifyContent: 'center', alignItems: 'center', padding: 16 }}>
          <Text style={{ ...TYPOGRAPHY.h2, color: COLORS.danger }}>
            Invalid booking
          </Text>
        </View>
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView style={styles.safeArea}>
      <View style={{ ...styles.header, paddingHorizontal: 16 }}>
        <Text style={styles.headerTitle}>💳 Payment</Text>
      </View>
      <ScrollView style={styles.container}>
        <View style={{ paddingVertical: 16 }}>
          <View style={styles.card}>
            <Text style={{ ...TYPOGRAPHY.caption, color: COLORS.textSecondary, marginBottom: 12 }}>
              BOOKING SUMMARY
            </Text>
            <View style={{ flexDirection: 'row', justifyContent: 'space-between', marginBottom: 12 }}>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text }}>Booking ID</Text>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text, fontWeight: '600' }}>
                #{bookingIdNum}
              </Text>
            </View>
            <View style={{ flexDirection: 'row', justifyContent: 'space-between' }}>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text }}>Total Amount</Text>
              <Text style={{ ...TYPOGRAPHY.h2, color: COLORS.primary }}>
                ${totalAmount.toFixed(2)}
              </Text>
            </View>
          </View>

          <View style={styles.card}>
            <Text style={{ ...TYPOGRAPHY.caption, color: COLORS.textSecondary, marginBottom: 16 }}>
              SELECT PAYMENT METHOD
            </Text>

            <View style={{ marginBottom: 16 }}>
              <View
                style={{
                  flexDirection: 'row',
                  alignItems: 'center',
                  justifyContent: 'space-between',
                  paddingBottom: 12,
                }}
              >
                <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text }}>Stripe</Text>
                <Switch
                  value={paymentMethod === 'stripe'}
                  onValueChange={() => setPaymentMethod('stripe')}
                />
              </View>
              <View
                style={{
                  flexDirection: 'row',
                  alignItems: 'center',
                  justifyContent: 'space-between',
                }}
              >
                <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text }}>PayPal</Text>
                <Switch
                  value={paymentMethod === 'paypal'}
                  onValueChange={() => setPaymentMethod('paypal')}
                />
              </View>
            </View>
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

          <Button
            label={`Pay with ${paymentMethod === 'stripe' ? 'Stripe' : 'PayPal'}`}
            onPress={handlePayment}
            loading={loading}
            disabled={loading}
          />

          <Button
            label="Cancel"
            onPress={() => router.back()}
            variant="secondary"
          />
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
