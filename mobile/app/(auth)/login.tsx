import React from 'react';
import { View, Text, TextInput, ScrollView, SafeAreaView, Alert } from 'react-native';
import { useRouter } from 'expo-router';
import { useAuthStore } from '@/stores';
import { Button, styles, COLORS, TYPOGRAPHY } from '@/components/UI';
import { useState } from 'react';

export default function LoginScreen() {
  const router = useRouter();
  const { login, loading, error } = useAuthStore();
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [formError, setFormError] = useState('');

  const handleLogin = async () => {
    setFormError('');
    if (!email || !password) {
      setFormError('Email and password are required');
      return;
    }

    try {
      await login(email, password);
      router.replace('/(tabs)');
    } catch (err) {
      const message = err instanceof Error ? err.message : 'Login failed';
      setFormError(message);
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <ScrollView style={styles.container}>
        <View style={{ paddingVertical: 40 }}>
          <Text style={{ ...TYPOGRAPHY.h1, color: COLORS.text, marginBottom: 8 }}>
            🌍 EasyGo
          </Text>
          <Text
            style={{
              ...TYPOGRAPHY.body,
              color: COLORS.textSecondary,
              marginBottom: 32,
            }}
          >
            Your Travel Adventure Starts Here
          </Text>

          <Text style={{ ...TYPOGRAPHY.h2, color: COLORS.text, marginBottom: 24 }}>
            Welcome Back
          </Text>

          {(formError || error) && (
            <View
              style={{
                backgroundColor: COLORS.danger + '20',
                borderRadius: 8,
                padding: 12,
                marginBottom: 16,
              }}
            >
              <Text style={{ color: COLORS.danger }}>
                {formError || error}
              </Text>
            </View>
          )}

          <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text, marginBottom: 8 }}>
            Email
          </Text>
          <TextInput
            style={styles.input}
            placeholder="your@email.com"
            value={email}
            onChangeText={setEmail}
            editable={!loading}
            keyboardType="email-address"
            autoCapitalize="none"
          />

          <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text, marginBottom: 8 }}>
            Password
          </Text>
          <TextInput
            style={styles.input}
            placeholder="••••••••"
            value={password}
            onChangeText={setPassword}
            editable={!loading}
            secureTextEntry
          />

          <Button
            label="Log In"
            onPress={handleLogin}
            loading={loading}
            disabled={loading}
          />

          <Text
            style={{
              textAlign: 'center',
              marginTop: 16,
              color: COLORS.textSecondary,
            }}
          >
            Don't have an account?{' '}
            <Text
              style={{ color: COLORS.primary, fontWeight: '600' }}
              onPress={() => router.push('/(auth)/signup')}
            >
              Sign Up
            </Text>
          </Text>
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
