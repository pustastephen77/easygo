import React from 'react';
import { View, Text, SafeAreaView } from 'react-native';
import { useLocalSearchParams, useRouter } from 'expo-router';
import { Button, styles, COLORS, TYPOGRAPHY } from '@/components/UI';

export default function PaymentSuccessScreen() {
  const router = useRouter();
  const { bookingId } = useLocalSearchParams();

  return (
    <SafeAreaView style={styles.safeArea}>
      <View style={{ flex: 1, justifyContent: 'center', alignItems: 'center', padding: 16 }}>
        <Text style={{ fontSize: 64, marginBottom: 24 }}>✅</Text>

        <Text style={{ ...TYPOGRAPHY.h1, color: COLORS.success, marginBottom: 12, textAlign: 'center' }}>
          Payment Successful!
        </Text>

        <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginBottom: 24, textAlign: 'center' }}>
          Your booking #{bookingId} has been confirmed. You'll receive a confirmation email shortly.
        </Text>

        <View style={{ width: '100%', gap: 12 }}>
          <Button
            label="View Booking Details"
            onPress={() => router.push(`/booking-detail?id=${bookingId}`)}
          />

          <Button
            label="Continue Shopping"
            onPress={() => router.replace('/(tabs)/flights')}
            variant="secondary"
          />

          <Button
            label="Go to Home"
            onPress={() => router.replace('/(tabs)')}
            variant="secondary"
          />
        </View>
      </View>
    </SafeAreaView>
  );
}
