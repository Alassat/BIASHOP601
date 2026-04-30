import pandas as pd
import json
import os

base = os.path.dirname(os.path.abspath(__file__))
data_dir = os.path.join(base, '..', 'data_new')
output_dir = os.path.join(base, 'data')
os.makedirs(output_dir, exist_ok=True)

print("Reading Excel files...")
users    = pd.read_excel(os.path.join(data_dir, 'users.xlsx'))
products = pd.read_excel(os.path.join(data_dir, 'products.xlsx'))
ratings  = pd.read_excel(os.path.join(data_dir, 'ratings.xlsx'))
behavior = pd.read_excel(os.path.join(data_dir, 'behavior_15500.xlsx'))

users    = users.dropna().drop_duplicates()
products = products.dropna().drop_duplicates()
ratings  = ratings.dropna().drop_duplicates()
behavior = behavior.dropna().drop_duplicates()

behavior['viewed']    = behavior['viewed'].astype(int)
behavior['clicked']   = behavior['clicked'].astype(int)
behavior['purchased'] = behavior['purchased'].astype(int)
ratings['rating']     = ratings['rating'].astype(float)
products['price']     = products['price'].astype(float)
products['product_id'] = products['product_id'].astype(int)

data = behavior.merge(ratings, on=['user_id', 'product_id'], how='left')
data = data.merge(products, on='product_id', how='left')
data = data.merge(users, on='user_id', how='left')

data['rating'] = data['rating'].fillna(0)
data['score']  = (
    data['viewed']    * 1 +
    data['clicked']   * 2 +
    data['purchased'] * 5 +
    data['rating']
)

cols = ['user_id', 'product_id', 'score', 'category', 'price']
data[cols].to_json(os.path.join(output_dir, 'merged_data.json'), orient='records')

products.to_json(os.path.join(output_dir, 'products.json'), orient='records')
users[['user_id', 'age', 'country']].to_json(os.path.join(output_dir, 'users.json'), orient='records')

print(f"Done! Users: {len(users)} | Products: {len(products)} | Records: {len(data)}")
print(f"Files saved to: {output_dir}")
