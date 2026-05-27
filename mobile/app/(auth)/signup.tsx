import React, { useState } from 'react';
import { View, Text, TextInput, ScrollView, SafeAreaView } from 'react-native';
import { useRouter } from 'expo-router';
import { useAuthStore } from '@/stores';
import { Button, styles, COLORS, TYPOGRAPHY } from '@/components/UI';

export default function SignupScreen() {
  const router = useRouter();
  const { signup, loading, error } = useAuthStore();
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');
  const [formError, setFormError] = useState('');

  const handleSignup = async () => {
    setFormError('');
    
    if (!name || !email || !password || !confirmPassword) {
      setFormError('All fields are required');
      return;
    }

    if (password !== confirmPassword) {
      setFormError('Passwords do not match');
      return;
    }

    if (password.length < 6) {
      setFormError('Password must be at least 6 characters');
      return;
    }

    try {
      await signup(name, email, password);
      router.replace('/(tabs)');
    } catch (err) {
      const message = err instanceof Error ? err.message : 'Signup failed';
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
            Create Account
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
            Full Name
          </Text>
          <TextInput
            style={styles.input}
            placeholder="John Doe"
            value={name}
            onChangeText={setName}
            editable={!loading}
          />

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

          <Text style={{ ...TYPOGRAPHY.body, color: COLORS.text, marginBottom: 8 }}>
            Confirm Password
          </Text>
          <TextInput
            style={styles.input}
            placeholder="••••••••"
            value={confirmPassword}
            onChangeText={setConfirmPassword}
            editable={!loading}
            secureTextEntry
          />

          <Button
            label="Create Account"
            onPress={handleSignup}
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
            Already have an account?{' '}
            <Text
              style={{ color: COLORS.primary, fontWeight: '600' }}
              onPress={() => router.push('/(auth)/login')}
            >
              Log In
            </Text>
          </Text>
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}
