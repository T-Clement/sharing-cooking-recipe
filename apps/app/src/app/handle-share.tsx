import { useIncomingShare } from "expo-sharing";
import { ScrollView, Text, View } from "react-native";

export default function HandleShareScreen() {
  const { sharedPayloads, error } = useIncomingShare();

  return (
    <ScrollView contentContainerStyle={{ padding: 24, backgroundColor: "white" }}>
      <Text
        style={{
          fontSize: 24,
          fontWeight: "bold",
        }}
      >
        Contenu reçu
      </Text>

      {sharedPayloads.map((payload, index) => (
        <View
          key={index}
          style={{ marginTop: 20 }}
        >
          <Text>Type : {payload.shareType}</Text>
          <Text>MIME : {payload.mimeType}</Text>

          <Text selectable style={{ marginTop: 10 }}>
            {payload.value}
          </Text>
        </View>
      ))}

      {error && (
        <Text style={{ marginTop: 20 }}>
          Erreur : {error.message}
        </Text>
      )}
    </ScrollView>
  );
}