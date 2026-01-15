import random
from pathlib import Path
from faker import Faker
import bcrypt
from datetime import datetime, timedelta, date

fake = Faker()
Faker.seed(0)
random.seed(0)

OUTPUT_FILE = "populate.sql"

# ===== CONFIG =====
NUM_USERS = 200
NUM_CAMPAIGNS = 80
NUM_CATEGORIES = 10
NUM_CHATS = 50
NUM_REPORTS = 40

NUM_CATEGORIES_PER_CAMPAIGN = (1, 3)
NUM_UPDATES_PER_CAMPAIGN = (1, 3)
NUM_COMMENTS_PER_CAMPAIGN = (2, 12)
NUM_DONATIONS_PER_CAMPAIGN = (1, 8)
NUM_MEDIA_PER_CAMPAIGN = (1, 4)
NUM_MESSAGES_PER_CHAT = (2, 10)
NUM_FOLLOWERS_PER_CAMPAIGN = (5, 20)
BLOCK_PERCENTAGE = 0.08

donation_types = ["Visible", "Anonymous"]
comment_states = ["Visible", "Deleted"]
activity_states = ["Active", "Suspended", "Banned"]
report_states = ["Pending", "Resolved"]

TODAY = date.today()

# ===== ID COUNTERS =====
c = {
    'user': 1,
    'admin': 1,
    'category': 1,
    'campaign': 1,
    'media': 1,
    'follower': 1,
    'donation': 1,
    'comment': 1,
    'update': 1,
    'chat': 1,
    'chat_message': 1,
    'comment_notification': 1,
    'donation_notification': 1,
    'update_notification': 1,
    'comment_notification_read': 1,
    'donation_notification_read': 1,
    'update_notification_read': 1,
    'comment_report': 1,
    'campaign_report': 1,
    'user_report': 1,
    'report': 1,
    'user_block': 1,
    'campaign_block': 1,
    'comment_block': 1
}

def sql_str(value):
    """Safely wrap a Python value in single quotes for SQL (NULL if None)."""
    if value is None:
        return "NULL"
    if isinstance(value, (datetime,)):
        value = value.strftime("%Y-%m-%d %H:%M:%S")
    value = str(value).replace("'", "''")
    return f"'{value}'"

sql_lines = ["-- ===== CROWDFUNDING DATA POPULATE =====\n"]

# ===== USERS (R07) =====
sql_lines.append("-- USERS")
users_list = []
fake.unique.clear()
raw_hash = bcrypt.hashpw(b"123456789", bcrypt.gensalt()).decode()
PASSWORD_HASH = raw_hash.replace("$2b$", "$2y$")
for i in range(1, NUM_USERS + 1):
    registration_date = fake.date_between(start_date='-3y', end_date=TODAY)
    profile_pic_url = f"https://picsum.photos/seed/user{i}/100/100"
    
    user = {
        'id': c['user'],
        'username': fake.unique.user_name(),
        'email': fake.unique.email(),
        'password': PASSWORD_HASH,
        'registration_date': registration_date,
        'bio': fake.sentence(nb_words=8),
        'nationality': fake.country(),
        'profile_picture': profile_pic_url,
        'status': 'Active'
    }
    users_list.append(user)
    sql_lines.append(
        f"INSERT INTO users (username, email, password, registration_date, bio, nationality, profile_picture, status) VALUES "
        f"({sql_str(user['username'])}, {sql_str(user['email'])}, {sql_str(user['password'])}, {sql_str(user['registration_date'])}, "
        f"{sql_str(user['bio'])}, {sql_str(user['nationality'])}, {sql_str(user['profile_picture'])}, {sql_str(user['status'])});"
    )
    c['user'] += 1
sql_lines.append("")


# ===== ADMINS (R19) =====
sql_lines.append("-- ADMINS")
admins = []
num_admins = max(1, int(NUM_USERS * 0.08))
admin_users = random.sample(users_list, k=num_admins)
for u in admin_users:
    admins.append({'id': c['admin'], 'id_user': u['id']})
    sql_lines.append(f"INSERT INTO admin (id, id_user) VALUES ({c['admin']}, {u['id']});")
    c['admin'] += 1
sql_lines.append("")

# ===== CATEGORIES (R13) =====
sql_lines.append("-- CATEGORIES")
category_names = ["Health","Education","Technology","Environment","Community","Animals","Art","Sports","Emergency","Social Impact"]
categories = []
for i in range(0, NUM_CATEGORIES):
    categories.append({'id': c['category'], 'name': category_names[i]})
    sql_lines.append(f"INSERT INTO category (id, name) VALUES ({c['category']}, {sql_str(category_names[i])});")
    c['category'] += 1
sql_lines.append("")

# ===== CAMPAIGNS (R11) and CAMPAIGN_MEDIA (R12) and CAMPAIGN_CATEGORY (R14) =====
sql_lines.append("-- CAMPAIGNS, CAMPAIGN_MEDIA, CAMPAIGN_CATEGORY")
campaigns = []
for _ in range(NUM_CAMPAIGNS):
    owner = random.choice(users_list)
    post_date = fake.date_between(start_date=owner['registration_date'], end_date=TODAY)
    expiry_date = fake.date_between(start_date=date.today() + timedelta(days=365), end_date=date.today() + timedelta(days=730))
    goal = round(random.uniform(100.0, 50000.0), 2)
    raised = 0.0
    camp = {
        'id': c['campaign'],
        'title': fake.catch_phrase(),
        'small_description': fake.sentence(nb_words=8),
        'long_description': fake.paragraph(nb_sentences=3),
        'post_date': post_date,
        'expiry_date': expiry_date,
        'goal': goal,
        'raised': raised,
        'status': 'Active',
        'id_user': owner['id']
    }
    campaigns.append(camp)
    sql_lines.append(
        f"INSERT INTO campaign (title, small_description, long_description, post_date, expiry_date, goal, raised, status, id_user) VALUES "
        f"({sql_str(camp['title'])}, {sql_str(camp['small_description'])}, {sql_str(camp['long_description'])}, "
        f"{sql_str(camp['post_date'])}, {sql_str(camp['expiry_date'])}, {camp['goal']}, {camp['raised']}, {sql_str(camp['status'])}, {camp['id_user']});"
    )

    # Campaign categories
    num_cats = random.randint(*NUM_CATEGORIES_PER_CAMPAIGN)
    selected = random.sample(categories, k=num_cats)
    for cat in selected:
        sql_lines.append(f"INSERT INTO campaign_category (id_category, id_campaign) VALUES ({cat['id']}, {camp['id']});")

    # Campaign media using Picsum
    num_media = random.randint(*NUM_MEDIA_PER_CAMPAIGN)
    for m in range(num_media):
        media_url = f"https://picsum.photos/seed/campaign{camp['id']*10+m}/400/250"
        sql_lines.append(f"INSERT INTO campaign_media (media, id_campaign) VALUES ({sql_str(media_url)}, {camp['id']});")
        c['media'] += 1

    c['campaign'] += 1
sql_lines.append("")

# ===== FOLLOWERS (R15) =====
sql_lines.append("-- FOLLOWERS")
followers = []
for camp in campaigns:
    num_followers = random.randint(*NUM_FOLLOWERS_PER_CAMPAIGN)
    possible = [u for u in users_list if u['registration_date'] <= camp['post_date']]
    if not possible:
        possible = users_list
    selected_followers = random.sample(possible, k=min(num_followers, len(possible)))
    for f in selected_followers:
        sql_lines.append(
            f"INSERT INTO follower (id_user, id_campaign) VALUES ({f['id']}, {camp['id']});"
        )
        followers.append({
            'id_user': f['id'],
            'id_campaign': camp['id']
        })
        c['follower'] += 1
sql_lines.append("")

# ===== DONATIONS (R05) and donation_notification (R02) and donation_notification_read (R09) =====
sql_lines.append("-- DONATIONS and DONATIONS NOTIFICATIONS")

for camp in campaigns:
    camp_followers = [
        f for f in users_list
        if f['registration_date'] <= camp['post_date']
        and f['id'] != camp['id_user']
    ]

    num_don = random.randint(*NUM_DONATIONS_PER_CAMPAIGN)
    total_raised = 0.0
    goal = float(camp['goal'])

    for _ in range(num_don):
        remaining = round(goal - total_raised, 2)
        if remaining <= 0:
            break
        max_value = min(remaining, 2000.0)
        value = round(random.uniform(5.0, max_value), 2)
        value = min(value, remaining)
        donation_date = fake.date_between(
            start_date=camp['post_date'],
            end_date=min(camp['expiry_date'], TODAY)
        )
        if camp_followers:
            donor = random.choice(camp_followers)
            donor_id = donor['id']
        else:
            donor_id = 1

        sql_lines.append(
            f"INSERT INTO donation (value, type, date, id_campaign, id_user) VALUES "
            f"({value}, {sql_str(random.choice(donation_types))}, {sql_str(donation_date)}, {camp['id']}, {donor_id});"
        )

        msg = f"New donation of {value} for campaign {camp['id']}"
        sql_lines.append(
            f"INSERT INTO donation_notification (message, date, id_donation) VALUES "
            f"({sql_str(msg)}, CURRENT_DATE, {c['donation']});"
        )

        c['donation'] += 1
        c['donation_notification'] += 1
        c['donation_notification_read'] += 1

        total_raised += value
sql_lines.append("")


# ===== COMMENTS (R06) and comment_notification (R01) and comment_notification_read (R08) =====
sql_lines.append("-- COMMENTS and COMMENTS NOTIFICATIONS")
comments = []
for camp in campaigns:
    num_comments = random.randint(*NUM_COMMENTS_PER_CAMPAIGN)
    followers_for_camp = [f['id_user'] for f in followers if f['id_campaign'] == camp['id'] and f['id_user'] != camp['id_user']]
    for _ in range(num_comments):
        if followers_for_camp:
            id_user = random.choice(followers_for_camp)
        else:
            id_user = random.choice(users_list)['id']

        comment_date = fake.date_between(start_date=camp['post_date'], end_date=min(camp['expiry_date'], TODAY))
        text = fake.sentence(nb_words=12)
        status = "Visible"
        sql_lines.append(
            f"INSERT INTO comment (text, date, status, id_campaign, id_user) VALUES "
            f"({sql_str(text)}, {sql_str(comment_date)}, {sql_str(status)}, {camp['id']}, {id_user});"
        )
        comments.append({'id': c['comment'], 'id_campaign': camp['id'], 'id_user': id_user, 'date': comment_date})
        notif_date = TODAY
        msg = f"New comment on campaign {camp['id']}"
        sql_lines.append(
            f"INSERT INTO comment_notification (message, date, id_comment) VALUES "
            f"({sql_str(msg)}, CURRENT_DATE, {c['comment']});"
        )

        c['comment'] += 1
        c['comment_notification'] += 1
        c['comment_notification_read'] += 1
sql_lines.append("")

# ===== CAMPAIGN UPDATES (R04) and update_notification (R03) and update_notification_read (R10) =====
sql_lines.append("-- CAMPAIGN UPDATES and UPDATE NOTIFICATIONS")
for camp in campaigns:
    num_updates = random.randint(*NUM_UPDATES_PER_CAMPAIGN)
    for _ in range(num_updates):
        update_date = TODAY
        title = fake.sentence(nb_words=6)
        description = fake.paragraph(nb_sentences=2)
        sql_lines.append(
            f"INSERT INTO campaign_update (title, description, date, id_user, id_campaign) VALUES "
            f"({sql_str(title)}, {sql_str(description)}, CURRENT_DATE, {camp['id_user']}, {camp['id']});"
        )
        msg = f"Update published for campaign {camp['id']}"
        sql_lines.append(
            f"INSERT INTO update_notification (message, date, id_update) VALUES "
            f"({sql_str(msg)}, CURRENT_DATE, {c['update']});"
        )

        c['update'] += 1
        c['update_notification'] += 1
sql_lines.append("")

# ===== CHATS (R24), USER_CHAT (R25), CHAT_MESSAGE (R23) =====
sql_lines.append("-- CHATS, USER_CHAT, CHAT_MESSAGE")
for _ in range(NUM_CHATS):
    sql_lines.append(f"INSERT INTO chat (id) VALUES ({c['chat']});")
    u1, u2 = random.sample(users_list, 2)
    sql_lines.append(f"INSERT INTO user_chat (id_chat, id_user) VALUES ({c['chat']}, {u1['id']});")
    sql_lines.append(f"INSERT INTO user_chat (id_chat, id_user) VALUES ({c['chat']}, {u2['id']});")
    num_msgs = random.randint(*NUM_MESSAGES_PER_CHAT)
    for _ in range(num_msgs):
        author = random.choice([u1, u2])
        msg_date = TODAY
        msg_text = fake.sentence(nb_words=10)
        sql_lines.append(
            f"INSERT INTO chat_message (text, date, id_user, id_chat) VALUES "
            f"({sql_str(msg_text)}, CURRENT_DATE, {author['id']}, {c['chat']});"
        )
        c['chat_message'] += 1
    c['chat'] += 1
sql_lines.append("")

# ===== REPORTS (R20, R21, R22) =====
sql_lines.append("-- REPORTS (comment_report, campaign_report, user_report)")
for _ in range(NUM_REPORTS):
    reporter = random.choice(users_list)
    report_date = fake.date_between(start_date=reporter['registration_date'], end_date=TODAY)
    status = random.choice(report_states)
    resolved_date = None
    admin_response = None
    admin_id = "NULL"
    if status == "Resolved":
        if admins:
            chosen_admin = random.choice(admins)
            admin_id = chosen_admin['id']
            resolved_date = fake.date_between(start_date=report_date, end_date=TODAY)
            admin_response = fake.sentence(nb_words=10)

    target_type = random.choice(['comment', 'campaign', 'user'])
    if target_type == 'comment' and comments:
        target_comment = random.choice(comments)
        sql_lines.append(
            f"INSERT INTO comment_report (reason, report_date, status, resolved_date, admin_response, id_reporter, id_comment) VALUES "
            f"({sql_str(fake.sentence(nb_words=4))}, {sql_str(report_date)}, {sql_str(status)}, "
            f"{sql_str(resolved_date) if resolved_date else 'NULL'}, {sql_str(admin_response) if admin_response else 'NULL'}, "
            f"{reporter['id']}, {target_comment['id']});"
        )
        c['comment_report'] += 1
        c['report'] += 1

    elif target_type == 'campaign':
        target_campaign = random.choice(campaigns)
        sql_lines.append(
            f"INSERT INTO campaign_report (reason, report_date, status, resolved_date, admin_response, id_reporter, id_campaign) VALUES "
            f"({sql_str(fake.sentence(nb_words=4))}, {sql_str(report_date)}, {sql_str(status)}, "
            f"{sql_str(resolved_date) if resolved_date else 'NULL'}, {sql_str(admin_response) if admin_response else 'NULL'}, "
            f"{reporter['id']}, {target_campaign['id']});"
        )
        c['campaign_report'] += 1
        c['report'] += 1

    else:
        target_user = random.choice(users_list)
        sql_lines.append(
            f"INSERT INTO user_report (reason, report_date, status, resolved_date, admin_response, id_reporter, id_reported) VALUES "
            f"({sql_str(fake.sentence(nb_words=4))}, {sql_str(report_date)}, {sql_str(status)}, "
            f"{sql_str(resolved_date) if resolved_date else 'NULL'}, {sql_str(admin_response) if admin_response else 'NULL'}, "
            f"{reporter['id']}, {target_user['id']});"
        )
        c['user_report'] += 1
        c['report'] += 1

sql_lines.append("")

# ===== BLOCKS (R16, R17, R18) =====
sql_lines.append("-- BLOCKS (user_block, campaign_block, comment_block)")
num_blocks = int(NUM_USERS * BLOCK_PERCENTAGE)
for _ in range(num_blocks):
    block_date = fake.date_between(start_date='-2y', end_date=TODAY)
    is_permanent = random.choice([True, False])
    duration = None if is_permanent else fake.date_between(start_date=date.today() + timedelta(days=1), end_date=date.today() + timedelta(days=365))
    reason = fake.sentence(nb_words=6)
    admin = random.choice(admins) if admins else None
    if not admin:
        continue

    block_type = random.choice(['user', 'campaign', 'comment'])
    if block_type == 'user':
        target = random.choice(users_list)
        sql_lines.append(
            f"INSERT INTO user_block (reason, start_date, end_date, is_permanent, id_user, id_admin) VALUES "
            f"({sql_str(reason)}, {sql_str(block_date)}, {sql_str(duration)}, "
            f"{'true' if is_permanent else 'false'}, {target['id']}, {admin['id']});"
        )
        sql_lines.append(f"UPDATE users SET status = 'Banned' WHERE id = {target['id']};")
        c['user_block'] += 1

    elif block_type == 'campaign':
        target = random.choice(campaigns)
        sql_lines.append(
            f"INSERT INTO campaign_block (reason, start_date, end_date, is_permanent, id_campaign, id_admin) VALUES "
            f"({sql_str(reason)}, {sql_str(block_date)}, {sql_str(duration)}, "
            f"{'true' if is_permanent else 'false'}, {target['id']}, {admin['id']});"
        )
        sql_lines.append(f"UPDATE campaign SET status = 'Banned' WHERE id = {target['id']};")
        c['campaign_block'] += 1

    else:
        if not comments:
            continue
        target = random.choice(comments)
        sql_lines.append(
            f"INSERT INTO comment_block (reason, start_date, end_date, is_permanent, id_comment, id_admin) VALUES "
            f"({sql_str(reason)}, {sql_str(block_date)}, {sql_str(duration)}, "
            f"{'true' if is_permanent else 'false'}, {target['id']}, {admin['id']});"
        )
        sql_lines.append(f"UPDATE comment SET status = 'Deleted' WHERE id = {target['id']};")
        c['comment_block'] += 1

sql_lines.append("")

# ===== WRITE FILE =====
Path(OUTPUT_FILE).write_text("\n".join(sql_lines))
print(f"Crowdfunding SQL populate file created: {OUTPUT_FILE}")
