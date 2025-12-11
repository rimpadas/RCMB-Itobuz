MAX=$(dscl . -list /Groups PrimaryGroupID | awk '{print $2}' | sort -n | tail -1)
GID=$((MAX+1))
sudo dscl . -create /Groups/rcmb
sudo dscl . -create /Groups/rcmb RealName "rcmb group"
sudo dscl . -create /Groups/rcmb PrimaryGroupID "$GID"

# add users to the group (adjust usernames)
sudo dscl . -append /Groups/rcmb GroupMembership itobuz kunal sujata

# flush cache and verify
sudo dscacheutil -flushcache
dscacheutil -q group -a name rcmb

# change group on uploads (use absolute path)
sudo chgrp -R rcmb /Volumes/data/shared-projects/rcmb.in/rcmb/wp-content/uploads

# optionally ensure group writable/readable
sudo chmod -R g+rwx /Volumes/data/shared-projects/rcmb.in/rcmb/wp-content/uploads