import React, { useEffect, useState } from 'react';
import { View, Text, ScrollView, SafeAreaView, TouchableOpacity } from 'react-native';
import { useRouter } from 'expo-router';
import { useAuthStore, useBookingStore } from '@/stores';
import { Button, LoadingSpinner, ErrorMessage, styles, COLORS, TYPOGRAPHY } from '@/components/UI';

export default function AccountScreen() {
  const router = useRouter();
  const { user, logout } = useAuthStore();
  const { bookings, loading, fetchBookings } = useBookingStore();
  const [loggingOut, setLoggingOut] = useState(false);

  useEffect(() => {
    if (user) {
      fetchBookings();
    }
  }, [user]);

  const handleLogout = async () => {
    setLoggingOut(true);
    try {
      await logout();
      router.replace('/(auth)/login');
    } catch (error) {
      console.error('Logout error:', error);
      setLoggingOut(false);
    }
  };

  if (!user) {
    return (
      <SafeAreaView style={styles.safeArea}>
        <View style={{ flex: 1, justifyContent: 'center', alignItems: 'center', padding: 16 }}>
          <Text style={{ ...TYPOGRAPHY.h2, color: COLORS.textSecondary, marginBottom: 24 }}>
            Please log in to view your account
          </Text>
          <Button
            label="Go to Login"
            onPress={() => router.replace('/(auth)/login')}
          />
        </View>
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView style={styles.safeArea}>
      <View style={{ ...styles.header, paddingHorizontal: 16 }}>
        <Text style={styles.headerTitle}>👤 Account</Text>
      </View>
      <ScrollView style={styles.container}>
        <View style={{ paddingVertical: 16 }}>
          {/* User Info */}
          <View style={styles.card}>
            <Text style={{ ...TYPOGRAPHY.caption, color: COLORS.textSecondary, marginBottom: 8 }}>
              PROFILE
            </Text>
            <View style={{ marginBottom: 16 }}>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginBottom: 4 }}>
                Name
              </Text>
              <Text style={{ ...TYPOGRAPHY.h3, color: COLORS.text }}>
                {user.name}
              </Text>
            </View>
            <View>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginBottom: 4 }}>
                Email
              </Text>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text }}>
                {user.email}
              </Text>
            </View>
          </View>

          {/* Bookings */}
          <View style={styles.section}>
            <Text style={styles.sectionTitle}>📋 Your Bookings</Text>
            {loading ? (
              <LoadingSpinner size="small" />
            ) : bookings.length === 0 ? (
              <View style={{ padding: 16, backgroundColor: COLORS.background, borderRadius: 8 }}>
                <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, textAlign: 'center' }}>
                  No bookings yet
                </Text>
              </View>
            ) : (
              bookings.map((booking) => (
                <TouchableOpacity
                  key={booking.id}
                  style={styles.card}
                  onPress={() => router.push(`/booking-detail?id=${booking.id}`)}
                >
                  <View style={{ flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' }}>
                    <View style={{ flex: 1 }}>
                      <Text style={{ ...TYPOGRAPHY.body, color: COLORS.textSecondary, marginBottom: 4 }}>
                        Booking #{booking.id}
                      </Text>
                      <Text style={{ ...TYPOGRAPHY.h3, color: COLORS.text }}>
                        ${booking.total.toFixed(2)}
                      </Text>
                      <Text style={{ ...TYPOGRAPHY.caption, color: COLORS.textSecondary, marginTop: 4 }}>
                        {new Date(booking.created_at).toLocaleDateString()}
                      </Text>
                    </View>
                    <Text style={{ ...TYPOGRAPHY.h2, color: COLORS.primary }}>→</Text>
                  </View>
                </TouchableOpacity>
              ))
            )}
          </View>

          {/* Settings */}
          <View style={styles.section}>
            <Text style={styles.sectionTitle}>⚙️ Settings</Text>
            <TouchableOpacity style={styles.card}>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text }}>
                Notifications
              </Text>
            </TouchableOpacity>
            <TouchableOpacity style={styles.card}>
              <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text }}>
                Payment Methods
              </Text>
            </TouchableOpacity>
          </View>

          {/* Logout */}
          <Button
            label="Log Out"
            onPress={handleLogout}
            variant="danger"
            loading={loggingOut}
            disabled={loggingOut}
          />
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
