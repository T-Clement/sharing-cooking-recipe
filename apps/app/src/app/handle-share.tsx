import { useIncomingShare } from 'expo-sharing';
import { ScrollView, Text, View } from 'react-native';

export default function HandleShareScreen() {
  const {
    sharedPayloads,
    isResolving,
    error,
  } = useIncomingShare();

  if (isResolving) {
    return <Text>Lecture du partage...</Text>;
  }

  if (error) {
    return <Text>Erreur : {error.message}</Text>;
  }

  return (
    <ScrollView contentContainerStyle={{ padding: 24 }}>
      <Text style={{ fontSize: 24, fontWeight: 'bold' }}>
        Contenu reçu
      </Text>

      {sharedPayloads.map((payload, index) => (
        <View key={index} style={{ marginTop: 20 }}>
          <Text>Type : {payload.shareType}</Text>
          <Text>MIME : {payload.mimeType}</Text>

          <Text style={{ marginTop: 10 }}>
            {payload.value}
          </Text>
        </View>
      ))}
    </ScrollView>
  );
}