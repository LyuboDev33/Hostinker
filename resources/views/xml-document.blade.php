{!! '<' . '?xml version="1.0" encoding="Windows-1251"?>' !!}
<audit>
    <eik>208679039</eik>
    <e_shop_n>RF0005985</e_shop_n>
    <domain_name>https://hostfox.net</domain_name>
    <creation_date>{{ $creationDate }}</creation_date>
    <mon>{{ $month }}</mon>
    <god>{{ $year }}</god>
    <e_shop_type>1</e_shop_type>
    <order>
        @foreach ($orders as $order)

            <orderenum>
                <ord_n>{{ $order['order_number'] }}</ord_n>
                <ord_d>{{ $order['order_date'] }}</ord_d>
                <doc_n>{{ $order['document_number'] }}</doc_n>
                <doc_date>{{ $order['document_date'] }}</doc_date>
                <art>
                    <artenum>
                        <art_name>{{ $order['product_name'] }}</art_name>
                        <art_quant>1.00</art_quant>
                        <art_price>{{ $order['product_price'] }}</art_price>
                        <art_vat_rate>{{ $order['vat_percent'] }}</art_vat_rate>
                        <art_vat>{{ $order['vat_amount'] }}</art_vat>
                        <art_sum>{{ $order['total_amount'] }}</art_sum>
                    </artenum>
                </art>
                <ord_total1>{{ $order['product_price'] }}</ord_total1>
                <ord_disc>0.00</ord_disc>
                <ord_vat>{{ $order['vat_amount'] }}</ord_vat>
                <ord_total2>{{ $order['total_amount'] }}</ord_total2>
                <paym>2</paym>
                <trans_n>{{ $order['transaction_id'] }}</trans_n>
                <pos_n>1-STRIPE</pos_n>
                <proc_id>IE3206488LH</proc_id>
            </orderenum>

        @endforeach
    </order>
    <r_ord>0</r_ord>
    <rorder />
</audit>
