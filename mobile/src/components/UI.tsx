import React from 'react';
import {
  View,
  Text,
  TouchableOpacity,
  StyleSheet,
  Image,
  FlatList,
  ActivityIndicator,
  ScrollView,
} from 'react-native';
import { Flight, Hotel, Destination } from '@/types';

const COLORS = {
  primary: '#007AFF',
  secondary: '#5AC8FA',
  danger: '#FF3B30',
  success: '#34C759',
  warning: '#FF9500',
  background: '#F2F2F7',
  surface: '#FFFFFF',
  text: '#000000',
  textSecondary: '#999999',
  border: '#E5E5EA',
};

export const TYPOGRAPHY = {
  h1: { fontSize: 32, fontWeight: 'bold' },
  h2: { fontSize: 24, fontWeight: 'bold' },
  h3: { fontSize: 20, fontWeight: 'bold' },
  body: { fontSize: 16, fontWeight: '400' },
  caption: { fontSize: 12, fontWeight: '400' },
};

export const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: COLORS.background,
  },
  container: {
    flex: 1,
    paddingHorizontal: 16,
    backgroundColor: COLORS.background,
  },
  header: {
    paddingVertical: 16,
    backgroundColor: COLORS.surface,
    borderBottomWidth: 1,
    borderBottomColor: COLORS.border,
  },
  headerTitle: {
    ...TYPOGRAPHY.h2,
    color: COLORS.text,
  },
  section: {
    paddingVertical: 12,
  },
  sectionTitle: {
    ...TYPOGRAPHY.h3,
    color: COLORS.text,
    marginBottom: 12,
  },
  card: {
    backgroundColor: COLORS.surface,
    borderRadius: 12,
    padding: 12,
    marginBottom: 12,
    shadowColor: '#000',
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  button: {
    backgroundColor: COLORS.primary,
    paddingVertical: 12,
    paddingHorizontal: 16,
    borderRadius: 8,
    alignItems: 'center',
  },
  buttonText: {
    color: COLORS.surface,
    ...TYPOGRAPHY.body,
    fontWeight: '600',
  },
  input: {
    backgroundColor: COLORS.surface,
    borderWidth: 1,
    borderColor: COLORS.border,
    borderRadius: 8,
    paddingHorizontal: 12,
    paddingVertical: 10,
    marginBottom: 12,
    fontSize: 16,
    color: COLORS.text,
  },
  error: {
    color: COLORS.danger,
    ...TYPOGRAPHY.caption,
    marginTop: 4,
  },
  badge: {
    backgroundColor: COLORS.danger,
    borderRadius: 20,
    paddingVertical: 4,
    paddingHorizontal: 8,
    alignItems: 'center',
  },
  badgeText: {
    color: COLORS.surface,
    ...TYPOGRAPHY.caption,
    fontWeight: '600',
  },
});

interface ButtonProps {
  label: string;
  onPress: () => void;
  variant?: 'primary' | 'secondary' | 'danger';
  loading?: boolean;
  disabled?: boolean;
}

export const Button: React.FC<ButtonProps> = ({
  label,
  onPress,
  variant = 'primary',
  loading = false,
  disabled = false,
}) => {
  const backgroundColor =
    variant === 'primary'
      ? COLORS.primary
      : variant === 'danger'
      ? COLORS.danger
      : COLORS.secondary;

  return (
    <TouchableOpacity
      style={[styles.button, { backgroundColor, opacity: disabled ? 0.6 : 1 }]}
      onPress={onPress}
      disabled={disabled || loading}
    >
      {loading ? (
        <ActivityIndicator color={COLORS.surface} />
      ) : (
        <Text style={styles.buttonText}>{label}</Text>
      )}
    </TouchableOpacity>
  );
};

interface CardProps {
  item: Flight | Hotel | Destination;
  onPress: () => void;
  onAddToCart: () => void;
}

export const ItemCard: React.FC<CardProps> = ({ item, onPress, onAddToCart }) => {
  return (
    <TouchableOpacity style={styles.card} onPress={onPress}>
      <View style={{ marginBottom: 8 }}>
        <View
          style={{
            backgroundColor: COLORS.background,
            borderRadius: 8,
            height: 150,
            marginBottom: 8,
          }}
        />
        <Text style={TYPOGRAPHY.h3}>{item.name}</Text>
        <Text style={{ ...TYPOGRAPHY.caption, color: COLORS.textSecondary, marginVertical: 4 }}>
          {item.description}
        </Text>
        <Text style={{ ...TYPOGRAPHY.body, color: COLORS.primary, fontWeight: '600' }}>
          ${item.price.toFixed(2)}
        </Text>
      </View>
      <Button label="Add to Cart" onPress={onAddToCart} variant="secondary" />
    </TouchableOpacity>
  );
};

interface LoadingProps {
  size?: 'small' | 'large';
}

export const LoadingSpinner: React.FC<LoadingProps> = ({ size = 'large' }) => (
  <View style={{ flex: 1, justifyContent: 'center', alignItems: 'center' }}>
    <ActivityIndicator size={size} color={COLORS.primary} />
  </View>
);

interface ErrorProps {
  message: string;
  onRetry?: () => void;
}

export const ErrorMessage: React.FC<ErrorProps> = ({ message, onRetry }) => (
  <View style={{ flex: 1, justifyContent: 'center', alignItems: 'center', padding: 16 }}>
    <Text style={{ ...TYPOGRAPHY.body, color: COLORS.danger, textAlign: 'center', marginBottom: 16 }}>
      {message}
    </Text>
    {onRetry && <Button label="Retry" onPress={onRetry} />}
  </View>
);

interface CartItemProps {
  id: number;
  name: string;
  price: number;
  quantity: number;
  onRemove: () => void;
  onQuantityChange: (qty: number) => void;
}

export const CartItemCard: React.FC<CartItemProps> = ({
  id,
  name,
  price,
  quantity,
  onRemove,
  onQuantityChange,
}) => (
  <View style={styles.card}>
    <View style={{ flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' }}>
      <View style={{ flex: 1 }}>
        <Text style={TYPOGRAPHY.h3}>{name}</Text>
        <Text style={{ ...TYPOGRAPHY.body, color: COLORS.primary, marginVertical: 4 }}>
          ${price.toFixed(2)} each
        </Text>
      </View>
      <View style={{ flexDirection: 'row', alignItems: 'center' }}>
        <TouchableOpacity
          onPress={() => onQuantityChange(quantity - 1)}
          style={{ paddingHorizontal: 8 }}
        >
          <Text style={{ ...TYPOGRAPHY.body, fontWeight: '600' }}>−</Text>
        </TouchableOpacity>
        <Text style={{ ...TYPOGRAPHY.body, paddingHorizontal: 8, fontWeight: '600' }}>
          {quantity}
        </Text>
        <TouchableOpacity
          onPress={() => onQuantityChange(quantity + 1)}
          style={{ paddingHorizontal: 8 }}
        >
          <Text style={{ ...TYPOGRAPHY.body, fontWeight: '600' }}>+</Text>
        </TouchableOpacity>
      </View>
    </View>
    <View
      style={{
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
        marginTop: 12,
      }}
    >
      <Text style={{ ...TYPOGRAPHY.body, fontWeight: '600' }}>
        Total: ${(price * quantity).toFixed(2)}
      </Text>
      <Button label="Remove" onPress={onRemove} variant="danger" />
    </View>
  </View>
);
