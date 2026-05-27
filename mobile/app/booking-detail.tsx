import React, { useEffect, useState } from 'react';
import { View, Text, ScrollView, SafeAreaView } from 'react-native';
import { useLocalSearchParams, useRouter } from 'expo-router';
import { useBookingStore } from '@/stores';
import { Button, LoadingSpinner, ErrorMessage, styles, COLORS, TYPOGRAPHY } from '@/components/UI';
import type { Booking } from '@/types';

export default function BookingDetailScreen() {
  const router = useRouter();
  const { id } = useLocalSearchParams();
  const { getBooking, error: storeError } = useBookingStore();
  const [booking, setBooking] = useState<Booking | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  const bookingId = typeof id === 'string' ? parseInt(id) : 0;

  useEffect(() => {
    if (!bookingId) return;

    const fetchBooking = async () => {
      setLoading(true);
      try {
        const data = await getBooking(bookingId);
        setBooking(data);
      } catch (err) {
        setError(err instanceof Error ? err.message : 'Failed to load booking');
      } finally {
        setLoading(false);
      }
    };

    fetchBooking();
  }, [bookingId]);

  if (loading) {
    return <LoadingSpinner />;
  }

  if (error || !booking) {
    return (
      <ErrorMessage
        message={error || 'Booking not found'}
        onRetry={() => router.back()}
      />
    );
  }

  return (
    <SafeAreaView style={styles.safeArea}>
      <View style={{ ...styles.header, paddingHorizontal: 16 }}>
        <Text style={styles.headerTitle}>📋 Booking Details</Text>
      </View>
      <ScrollView style={styles.container}>
        <View style={{ paddingVertical: 16 }}>
          <View style={styles.card}>
            <Text style={{ ...TYPOGRAPHY.caption, color: COLORS.textSecondary, marginBottom: 12 }}>
              BOOKING INFORMATION
            </Text>
            <View style={{ marginBottom: 12 }}>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginBottom: 4 }}>
                Booking ID
              </Text>
              <Text style={{ ...TYPOGRAPHY.h3, color: COLORS.text }}>
                #{booking.id}
              </Text>
            </View>
            <View style={{ marginBottom: 12 }}>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginBottom: 4 }}>
                Customer Name
              </Text>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text }}>
                {booking.customer_name}
              </Text>
            </View>
            <View style={{ marginBottom: 12 }}>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginBottom: 4 }}>
                Email
              </Text>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text }}>
                {booking.customer_email}
              </Text>
            </View>
          </View>

          <View style={styles.card}>
            <Text style={{ ...TYPOGRAPHY.caption, color: COLORS.textSecondary, marginBottom: 12 }}>
              TRAVEL DETAILS
            </Text>
            <View style={{ marginBottom: 12 }}>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginBottom: 4 }}>
                Travel Date
              </Text>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text }}>
                {new Date(booking.travel_date).toLocaleDateString()}
              </Text>
            </View>
            <View>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginBottom: 4 }}>
                Booked On
              </Text>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text }}>
                {new Date(booking.created_at).toLocaleDateString()}
              </Text>
            </View>
          </View>

          <View style={styles.card}>
            <Text style={{ ...TYPOGRAPHY.caption, color: COLORS.textSecondary, marginBottom: 12 }}>
              TOTAL AMOUNT
            </Text>
            <Text style={{ ...TYPOGRAPHY.h1, color: COLORS.primary }}>
              ${booking.total.toFixed(2)}
            </Text>
          </View>

          <Button
            label="Go Back"
            onPress={() => router.back()}
          />
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
