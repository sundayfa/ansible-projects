Vagrant.configure('2') do |config|
    config.vm.define "server" do |machine|
        machine.vm.box = 'fedora-43-cloud-base'
        machine.vm.box_url = 'https://download.fedoraproject.org/pub/fedora/linux/releases/43/Cloud/x86_64/images/Fedora-Cloud-Base-Vagrant-VirtualBox-43-1.6.x86_64.vagrant.virtualbox.box'
        machine.vm.hostname = 'server.local'
        machine.vm.network "public_network"
        machine.vm.disk :disk, size: "40GB", primary: true
        machine.vm.synced_folder ".", "/vagrant", disabled: true

        machine.vm.provider "virtualbox" do |box|
            box.gui = true
            box.name = "baso-01-22-vuln-cool-server-2026"
            box.cpus = '4'
            box.memory = '4096'
            box.customize ["modifyvm", :id, "--graphicscontroller", "vboxsvga"]
        end
        machine.vm.provision "ansible" do |ansible|
            ansible.playbook = "playbook.yaml"
        end

    end
end
