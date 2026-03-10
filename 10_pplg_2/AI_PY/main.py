import google.generativeai as genai

# ambil model
model = genai.GenerativeModel("gemini-3-flash-preview")

# meggunakan input api sendiri
genai.configure(api_key="AIzaSyCUEVaOlfmQSsONePYd9IbjDZgQ5szsuxI")

# pertanyaan
ask = int(input("mau tanya apa?"))

# megelola isi dari pertanyaan
response = model.generate_content(ask)

# output
print(response.text)