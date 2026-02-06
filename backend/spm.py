
import pandas as pd
import re
from sklearn.model_selection import train_test_split
from sklearn.feature_extraction.text import CountVectorizer
from sklearn.naive_bayes import MultinomialNB
from sklearn.metrics import accuracy_score, confusion_matrix, classification_report

# 1. Load CSV File
try:
    df = pd.read_csv('spam.csv', encoding='ISO-8859-1')[['v1', 'v2']]
except FileNotFoundError:
    print("Error: 'spam.csv' not found. Make sure it's in the same folder as this script.")
    exit()

df.columns = ['label', 'message']

# 2. Handle missing or non-string values in 'message'
df['message'] = df['message'].fillna('').astype(str)

# 3. Preprocess text function
def preprocess(text):
    text = text.lower()                 # Convert to lowercase
    text = re.sub(r'\W', ' ', text)     # Remove non-word characters
    text = re.sub(r'\s+', ' ', text)    # Replace multiple spaces with one
    return text.strip()

# Apply preprocessing
df['message'] = df['message'].apply(preprocess)

# 4. Convert label to binary: ham=0, spam=1
df['label_num'] = df['label'].map({'ham': 0, 'spam': 1})

# 5. Split dataset
X_train, X_test, y_train, y_test = train_test_split(
    df['message'], df['label_num'], test_size=0.2, random_state=42
)

# 6. Vectorize text using CountVectorizer
vectorizer = CountVectorizer()
X_train_vec = vectorizer.fit_transform(X_train)
X_test_vec = vectorizer.transform(X_test)

# 7. Train Naive Bayes classifier
model = MultinomialNB()
model.fit(X_train_vec, y_train)

# 8. Evaluate model
y_pred = model.predict(X_test_vec)
print("\n=== Model Evaluation ===")
print("Accuracy:", accuracy_score(y_test, y_pred))
print("Confusion Matrix:\n", confusion_matrix(y_test, y_pred))
print("Classification Report:\n", classification_report(y_test, y_pred, target_names=["Ham", "Spam"]))


# ✅ 9. Interactive mode for
def run_interactive():
    print("\n=== Spam Message Checker ===")
    print("Type a message to check if it's Spam or Ham. Type 'exit' to quit.")
    while True:
        new_msg = input("\nEnter message: ").strip()
        if new_msg.lower() == 'exit':
            print("Goodbye!")
            break
        if not new_msg:
            print("Please enter a valid message.")
            continue
        new_msg_clean = preprocess(new_msg)
        new_vec = vectorizer.transform([new_msg_clean])
        prediction = model.predict(new_vec)
        print("Prediction:", "Spam" if prediction[0] == 1 else "Not Spam")


# ✅ 10. Function for Flask API
def predict_message(text: str):
    """
    Returns 'spam' or 'ham' for a given text input.
    This function can be called by Flask API.
    """
    try:
        txt = preprocess(text)
        X = vectorizer.transform([txt])
        pred = model.predict(X)[0]
        return 'spam' if int(pred) == 1 else 'ham'
    except Exception as e:
        print("Error in prediction:", e)
        # simple fallback
        if any(w in text.lower() for w in ['win', 'congrat', 'click', '$']):
            return 'spam'
        return 'ham'


# ✅ Run the interactive checker only when executed directly
if __name__ == "__main__":
    run_interactive()
