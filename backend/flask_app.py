from flask import Flask, request, jsonify
from flask_cors import CORS
from spm import predict_message

app = Flask(__name__)
CORS(app)

@app.route("/")
def home():
    return "Spam Detector API running"

@app.route("/predict", methods=["POST"])
def predict():
    data = request.get_json(force=True)
    text = data.get("text","")
    result = predict_message(text)
    return jsonify({"result": result})

if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000, debug=True)
